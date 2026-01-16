<?php

namespace Modules\Hotels\Http\Controllers\Api;

use App\Helpers\TimezoneHelper;
use App\Http\Controllers\Controller;
use App\Models\FacilityCategory;
use App\Models\GuestInformation;
use App\Models\Hotel;
use App\Models\HotelPropertyType;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionDeal;
use App\Models\TransactionHotelDetail;
use App\Models\TransactionStatus;
use App\Models\TransactionType;
use App\Services\MasayaServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Modules\EmailTemplates\Events\HotelBooking;
use Modules\Hotels\Notifications\GroupRatesNotification;
use Modules\Hotels\Services\HotelQueryService;
use Modules\Hotels\Services\BookingService;
use Modules\Hotels\Transformers\BookingResource;
use Modules\Hotels\Transformers\FacilityResource;
use Modules\Hotels\Transformers\HotelResource;
use Modules\Hotels\Transformers\PropertyResource;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\MasayaPoints\Services\MasayaPointsService;
use Modules\PaymentGateways\Services\PaymentGatewayService;

class HotelsController extends Controller
{
    protected HotelQueryService $hotelQueryService;
    protected MasayaServices $masayaServices;

    public function __construct(HotelQueryService $hotelQueryService, MasayaServices $masayaServices)
    {
        $this->hotelQueryService = $hotelQueryService;
        $this->masayaServices = $masayaServices;
    }

    public function all(Request $request)
    {
        // Set currency from request if provided, otherwise keep session currency
        if ($request->has('currency')) {
            Session::put('currency', $request->input('currency'));
        }

        $featured = $request->featured;

        $hotels = $this->hotelQueryService->getFeatured(featured: (bool) $request->featured);

        // Get the actual maximum price range from all available rooms
        $priceRange = $this->hotelQueryService->getGlobalPriceRange();

        return response()->json([
            'hotels' => HotelResource::collection($hotels),
            'minPrice' => $priceRange->min() ?? 0,
            'maxPrice' => $priceRange->max() ?? 999999,
            'currency_sign' => Session::get('currency_sign')
        ], 200);
    }

    public function bookings(Request $request)
    {
        $query = TransactionHotelDetail::query()
            ->with(['hotel', 'transactionDeal', 'room.roomType.roomImage']);

        $upcoming = $query->whereHas('transactionDeal.transaction', function ($q) {
            $q->where('userId', auth()->user()->id)
                ->where('transactionStatusId', TransactionStatus::paid());
        })->get();

        $completed = $query->whereHas('transactionDeal.transaction', function ($q) {
            $q->where('userId', auth()->user()->id)
                ->whereIn('transactionStatusId', [TransactionStatus::used(), TransactionStatus::earn()]);
        })->get();

        $cancelled = $query->whereHas('transactionDeal.transaction', function ($q) {
            $q->where('userId', auth()->user()->id)
                ->where('transactionStatusId', TransactionStatus::cancelled());
        })->get();

        return response()->json([
            'upcoming'  => BookingResource::collection($upcoming),
            'completed' => BookingResource::collection($completed),
            'cancelled' => BookingResource::collection($cancelled),
        ], 200);
    }

    public function search(Request $request)
    {
        // Set currency from request if provided, otherwise keep session currency
        if ($request->has('currency')) {
            Session::put('currency', $request->input('currency'));
        }

        $dates = $request->input('dates', [
            now()->format('Y-m-d'),
            now()->copy()->addDay()->format('Y-m-d'),
        ]);
        session(['startDate' => $dates[0], 'endDate' => $dates[1]]);

        // Get overall price range FIRST (for slider bounds)
        $overallPriceRange = $this->getOverallPriceRange($dates[0], $dates[1]);

        $hotelsQuery = Hotel::query();

        // If destination is given, try matching it to hotel name, address, or city
        $destination = strtolower($request->input('destination', ''));
        if (!empty($destination)) {
            $destinationNoSpace = str_replace(' ', '', $destination);

            $hotelsQuery->where(function ($query) use ($destination, $destinationNoSpace) {
                $query->whereRaw('REPLACE(LOWER(hotelName), " ", "") LIKE ?', ["%{$destinationNoSpace}%"])
                    ->orWhereRaw('REPLACE(LOWER(address), " ", "") LIKE ?', ["%{$destinationNoSpace}%"])
                    ->orWhereRaw('LOWER(city) = ?', [$destination])
                    ->orWhereRaw('LOWER(city) = ?', ["$destination city"])
                    ->orWhereRaw('LOWER(city) = ?', ["city of $destination"]);
            });
        }

        // Availability and filter conditions
        $rooms        = (int) $request->input('rooms', 1);
        $adults       = (int) $request->input('adults', 1);
        $adultPerRoom = ceil($adults / $rooms);
        $minPrice     = $request->input('minPrice', 0);
        $minPrice     = $request->input('minPrice', 0);
        $minPrice     = $minPrice > 0 ? $this->masayaServices->convertToPHPValue((float) $minPrice) : 0;
        $maxPrice     = $this->masayaServices->convertToPHPValue((float) $request->input('maxPrice', $overallPriceRange->maxPrice ?? 999999));
        $startDate    = $dates[0];
        $endDate      = $dates[1];

        $hotelsQuery->whereHas('room', function ($query) use (
            $startDate,
            $endDate,
            $rooms,
            $adultPerRoom,
            $minPrice,
            $maxPrice
        ) {
            $query->where('status', 1)
                ->whereBetween('date', [$startDate, $endDate])
                ->availableWithin($startDate, $endDate, $rooms)
                ->whereBetween('sellingPrice', [$minPrice, $maxPrice])
                ->where('masayaPoints', '>', 0)
                ->whereHas('ratePlan', fn($q) => $q->where('status', 1))
                ->whereHas('roomType', fn($q) => $q->where('adultMax', '>=', $adultPerRoom))
                ->groupBy('hotelId');
        });

        // Additional filters
        $facilities    = (array) $request->input('facilities', []);
        $propertyTypes = (array) $request->input('propertyType', []);
        $ratings       = (array) $request->input('ratings', []);

        $hotelsQuery
            ->facilities($facilities)
            ->propertyType($propertyTypes)
            ->rating($ratings)
            ->with(['room' => function ($query) use ($startDate, $endDate, $rooms, $adultPerRoom, $minPrice, $maxPrice) {
                $query->select('hotelId', DB::raw('MIN(sellingPrice) as sellingPrice'), DB::raw('MIN(masayaPoints) as masayaPoints'))
                    ->where('status', 1)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->availableWithin($startDate, $endDate, $rooms)
                    // ->whereBetween('sellingPrice', [$minPrice, $maxPrice])
                    ->where('masayaPoints', '>', 0)
                    ->whereHas('ratePlan', fn($q) => $q->where('status', 1))
                    ->whereHas('roomType', fn($q) => $q->where('adultMax', '>=', $adultPerRoom))
                    ->groupBy('hotelId');
            }]);

        // Get filtered hotel IDs
        $hotelIds = $hotelsQuery->pluck('id');

        // Get paginated results
        $hotels = $hotelsQuery->paginate(12);

        // Property Types used by the filtered hotels
        $propertyTypesData = HotelPropertyType::withCount(['hotel' => function ($query) use ($hotelIds) {
            $query->whereIn('id', $hotelIds);
        }])->get();

        // Facilities used by the filtered hotels
        $facilitiesData = FacilityCategory::with([
            'facility' => function ($query) use ($hotelIds) {
                $query->withCount([
                    'hotelFacility as hotel_count' => function ($q) use ($hotelIds) {
                        $q->whereIn('hotelId', $hotelIds);
                    }
                ])
                    ->having('hotel_count', '>', 0); // hide facilities with count <= 0
            }
        ])
            ->whereHas('facility.hotelFacility', function ($q) use ($hotelIds) {
                $q->whereIn('hotelId', $hotelIds);
            }) // keep categories that have at least one facility with count > 0
            ->get();

        return response()->json([
            'message'       => 'success',
            'hotels'        => [
                'data'          => HotelResource::collection($hotels),
                'current_page'  => $hotels->currentPage(),
                'per_page'      => $hotels->perPage(),
                'total'         => $hotels->total(),
                'last_page'     => $hotels->lastPage(),
                'next_page_url' => $hotels->nextPageUrl(),
                'prev_page_url' => $hotels->previousPageUrl(),
                'min_price' => $overallPriceRange->minPrice ?? 0,
                'max_price' => $overallPriceRange->maxPrice ?? 999999,
                'currency_sign' => Session::get('currency_sign')
            ],
            'propertyTypes' => PropertyResource::collection($propertyTypesData),
            'facilities'    => FacilityResource::collection($facilitiesData),
        ], 200);
    }

    /**
     * Get the overall price range for all available hotels (for slider bounds)
     */
    private function getOverallPriceRange($startDate, $endDate)
    {
        $rooms = Room::where('status', 1)
            ->whereBetween('date', [$startDate, $endDate])
            ->where('availability', '>', 0)
            ->where('sellingPrice', '>', 0)
            ->where('masayaPoints', '>', 0)
            ->whereHas('hotel', function ($q) {
                $q->where('status', 1);
            })
            ->whereHas('ratePlan', function ($q) {
                $q->where('status', 1);
            })
            ->whereHas('roomType')
            ->get();

        $convertedPrices = $rooms->map(fn($room) => round((float) $room->converted_price_raw, 2));

        return (object)[
            'minPrice' => $convertedPrices->min() ?? 0,
            'maxPrice' => $convertedPrices->max() ?? 999999,
        ];
    }

    public function groupRates(Request $request)
    {
        $details = [
            'subject'     => 'Exclusive Group Rates',
            'name'        => $request->name,
            'email'       => $request->email,
            'group'       => $request->group,
            'phone'       => $request->phone,
            'destination' => $request->destination,
            'dates'       => count($request->dates) > 0 ? implode(' to ', $request->dates) : null,
            'adults'      => $request->adults,
            'childrens'   => $request->childrens,
            'rooms'       => $request->rooms,
        ];

        Notification::route('mail', env('BOOKING_EMAIL'))->notify(new GroupRatesNotification($details));

        return response()->json(['message' => 'Your email has been successfully sent to the admins. We will get back to you shortly.'], 200);
    }

    public function details($id, Request $request)
    {
        try {
            // Fetch hotel with related data
            $hotel = Hotel::with([
                'hotelFacility.facility.category',
                'hotelFacility' => function ($query) {
                    $query->orderBy('isHighlight', 'DESC');
                },
                'roomType.roomImage',
                'cancellation',
                'termsAndConditions',
                'hotelImage'    => function ($query) {
                    $query->orderBy('isPrimary', 'DESC');
                },
            ])->where('id', $id)->firstOrFail();

            $startDate = $request->filled('startDate')
                ? Carbon::parse($request->startDate)->format('Y-m-d')
                : Carbon::today()->format('Y-m-d');

            $endDate = $request->filled('endDate')
                ? Carbon::parse($request->endDate)->format('Y-m-d')
                : Carbon::parse($startDate)->addDay()->format('Y-m-d');

            // Get user's timezone for proper date/time comparison
            $userTimezone = TimezoneHelper::getUserTimezone($request);
            $currentDateTime = Carbon::now($userTimezone);
            $checkInDate = Carbon::parse($startDate, $userTimezone);

            $rooms = Room::query()
                ->where('hotelId', $id)
                ->where('status', 1)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('sellingPrice', '>', 0)
                ->where('masayaPoints', '>', 0)
                // Exclude rooms where check-in time has passed
                ->where(function ($query) use ($checkInDate, $currentDateTime, $hotel) {
                    $query->whereRaw('? < CONCAT(?, " ", IFNULL((SELECT checkIn FROM hotels WHERE id = ?), "12:00:00"))', [
                        $currentDateTime->format('Y-m-d H:i:s'),
                        $checkInDate->format('Y-m-d'),
                        $hotel->id
                    ]);
                })
                ->whereHas('ratePlan', fn($q) => $q->where('status', 1))
                ->whereHas(
                    'roomType',
                    fn($q) => $q
                        ->where('status', 1)
                        ->where('adultMax', '>=', $request->adults)
                )
                // ->whereHas('roomType.roomImage')
                ->with([
                    'ratePlan.inclusion.amenity',
                    'discountRate',
                    'roomType.roomImage' => fn($q) => $q->orderBy('isPrimary', 'DESC'),
                ])
                ->select(
                    '*',
                    DB::raw('MIN(sellingPrice) as price'),
                    DB::raw('MIN(masayaPoints) as masayaPoints'),
                    DB::raw('MIN(availability) - IFNULL((
                        SELECT SUM(thd.count)
                        FROM transactionHotelDetails thd
                        JOIN transactionDeals td ON thd.transactionDealsId = td.id
                        JOIN transactions t ON td.transactionId = t.id
                        WHERE thd.roomId = rooms.id
                        AND thd.checkIn <= "' . $endDate . '"
                        AND thd.checkOut > "' . $startDate . '"
                        AND t.transactionStatusId IN (' . TransactionStatus::paid() . ', ' . TransactionStatus::used() . ', ' . TransactionStatus::earn() . ')
                    ), 0) as availableRooms')
                )
                ->groupBy('roomTypeId', 'ratePlanId')
                ->having('availableRooms', '>=', $request->rooms)
                ->orderBy('price');

            // Fetch facility categories related to the hotel
            $categories = FacilityCategory::whereHas('facility.hotelFacility', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })->get()->map(function ($category) {
                $category->name = app(MasayaServices::class)->translate($category->name, 'hotels');
                return $category;
            });

            // Apply sorting if provided
            if ($request->filled('sortBy')) {
                $sort  = explode('|', $request->input('sortBy'));
                $rooms = ($sort[1] === 'asc') ? $rooms->sortBy('price') : $rooms->sortByDesc('price');
            }

            $rooms = $rooms->get();

            $hotel->city = $this->masayaServices->translate($hotel->city, 'hotels');
            $hotel->country = $this->masayaServices->translate($hotel->country, 'hotels');
            $hotel->hotelName = $this->masayaServices->translateContent('hotel', $hotel->id, 'title', $hotel->hotelName);
            $hotel->description = $this->masayaServices->translateContent('hotel', $hotel->id, 'description', $hotel->description);

            if ($hotel->cancellation && isset($hotel->cancellation[0])) {
                $hotel->cancellation[0]->policy = $this->masayaServices->translateContent('hotel', $hotel->id, 'cancellation_policy', $hotel->cancellation[0]->policy);
            }

            if ($hotel->termsAndConditions && isset($hotel->termsAndConditions[0])) {
                $hotel->termsAndConditions[0]->termsAndConditions = $this->masayaServices->translateContent('hotel', $hotel->id, 'terms_and_conditions', $hotel->termsAndConditions[0]->termsAndConditions);
            }

            if ($hotel->roomType) {
                foreach ($hotel->roomType as $rt) {
                    $rt->type = $this->masayaServices->translate($rt->type, 'hotels');
                }
            }

            $rooms->transform(function ($room) {
                if ($room->roomType) {
                    $room->roomType->type = $this->masayaServices->translate($room->roomType->type, 'hotels');
                }
                return $room;
            });

            return response()->json([
                'message'    => 'success',
                'hotel'      => $hotel,
                'rooms'      => $rooms,
                'categories' => $categories,
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function roomAvailable(Request $request, MasayaServices $masayaServices)
    {
        try {
            // Store currency in session
            Session::put('currency', $request->input('currency'));

            // Parse start and end dates
            $startDate = Carbon::parse($request->input('startDate'))->format('Y-m-d');
            $endDate   = Carbon::parse($request->input('endDate'))->format('Y-m-d');
            $nights    = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate));

            // Get user's timezone for proper date/time comparison
            $userTimezone = TimezoneHelper::getUserTimezone($request);
            $currentDateTime = Carbon::now($userTimezone);
            $checkInDate = Carbon::parse($startDate, $userTimezone);

            // Get hotel information to check check-in time
            $roomTypeId = $request->input('roomTypeId');
            $hotel = Room::where('roomTypeId', $roomTypeId)
                ->with('roomType.hotel')
                ->first()
                ->roomType
                ->hotel;

            // Check if current time has passed the check-in time for today
            if ($checkInDate->isToday()) {
                $hotelCheckInTime = $hotel->checkIn ?? '12:00:00';
                $checkInDateTime = Carbon::parse($checkInDate->format('Y-m-d') . ' ' . $hotelCheckInTime, $userTimezone);

                if ($currentDateTime->gte($checkInDateTime)) {
                    return response()->json(['message' => 'Check-in time has passed for today. Please select a different date.'], 400);
                }
            }

            // Build the query
            $query = Room::with(['discountRate', 'roomType'])
                ->where('roomTypeId', $request->input('roomTypeId'))
                ->where('ratePlanId', $request->input('ratePlanId'))
                ->whereNotNull('availability');

            // Apply date range filtering
            if ($nights > 1) {
                $query->whereBetween('date', [$startDate, Carbon::parse($endDate)->subDay()->format('Y-m-d')]);
            } else {
                $query->whereDate('date', $startDate);
            }

            // Fetch room details
            $details = $query->get();

            // Check if rooms are available
            if ($details->isEmpty()) {
                return response()->json(['message' => 'No rooms available'], 404);
            }

            $room          = $details->first();
            $price         = 0;
            $discount      = 0;
            $masayaPoints  = 0;
            $selectedRooms = [];

            foreach ($details as $index => $detail) {
                $sellingPrice = $details[$index == 0 ? 0 : 1]->sellingPrice;
                $roomDiscount = 0;

                // Apply discount if available
                if ($detail->discountRateId > 0) {
                    $roomDiscount = $sellingPrice * ($detail->discountRate->rate / 100);
                    $discount += $roomDiscount;
                    $price += $sellingPrice - $roomDiscount;
                } else {
                    $price += $sellingPrice;
                }

                $selectedRooms[$index] = [
                    'date'  => $detail->date,
                    'price' => $masayaServices->convert($sellingPrice),
                ];

                $masayaPoints += $detail->masayaPoints;
            }

            // Calculate total price for selected rooms (multiply by total rooms selected)
            $price *= $request->input('total_rooms');

            return response()->json([
                'message'             => 'success',
                'details'             => $details,
                'room'                => $room,
                'nights'              => $nights,
                'converted'           => $masayaServices->convertValue($price),
                'originalPrice'       => $price,
                'minimumAvailability' => $room->availability,
                'currency'            => Session::get('currency'),
                'discount'            => $discount,
                'masayaPoints'        => $masayaPoints,
                'selectedRooms'       => $selectedRooms,
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function book(Request $request)
    {
        try {

            DB::beginTransaction();

            $dates = $request->input('dates');
            if ($dates[1] == null) {
                $dates[1] = \Carbon\Carbon::parse($dates[0])->addDay()->format('Y-m-d');
            }

            $addToCart   = TransactionStatus::cart();
            $transaction = new Transaction([
                'userId'              => auth()->user()->id,
                // 'transactionNumber' => $this->generateTransactionNo(),
                'transactionStatusId' => $addToCart,
                'addedToCart'         => date('Y-m-d'),
                'totalPrice'          => $request->input('original_sub_total'),
                'unitPrice'           => $request->input('original_sub_total'),
            ]);
            $transaction->save();

            $transactionTypeId = TransactionType::where('transactionType', 'Hotel')->first()->id;
            $transactionDeal   = new TransactionDeal([
                'transactionId'     => $transaction->id,
                'transactionTypeId' => $transactionTypeId,
            ]);
            $transactionDeal->save();

            for ($x = 0; $x < count($request->input('rooms')); $x++) {
                $room = Room::find($request->input('rooms')[$x]);

                if ($room->availability < $request->input('total_rooms')) {
                    DB::rollBack();

                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Quantity exceed the availability of room for the selected date(s), available rooms are ' . $room->availability . '.',
                    ], 500);
                }

                TransactionHotelDetail::create([
                    'transactionDealsId' => $transactionDeal->id,
                    'roomId'             => $request->input('rooms')[$x],
                    'count'              => $request->input('total_rooms'),
                    'hotelId'            => $room->hotelId,
                    'adults'             => $request->input('adults'),
                    'children'           => $request->input('children'),
                    'checkIn'            => $dates[0],
                    'checkOut'           => $dates[1],
                ]);

                TransactionActionHistory::create([
                    'transactionId' => $transaction->id,
                    'userId'        => Auth::id(),
                    'action'        => 'Added to Cart',
                    'description'   => 'Hotel Room has been added to cart',
                ]);
            }

            DB::commit();

            return response()->json([
                'status'       => 'success',
                'message'      => 'Successfully Booked!',
                'checkout_url' => url('/hotels/checkout/' . Crypt::encryptString($transaction->id)),
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function processBooking(Request $request, PaymentGatewayService $paymentGatewayService, BookingService $bookingService)
    {

        $transaction = Transaction::with([
            'transactionDeal.transactionHotelDetail.room.roomType' => function ($query) {
                $query->with(['roomImage', 'hotel']);
            },
        ])->with('guestInformation')->find($request->transaction_id);

        if ($transaction) {

            //lets delete old guest information first
            GuestInformation::where('transactionId', $transaction->id)->delete();
            foreach ($request->room_guests as $key => $rooms) {
                foreach ($rooms as $key => $guest) {
                    GuestInformation::create([
                        'transactionId' => $transaction->id,
                        'fullName'      => $guest['full_name'],
                        'email'         => $guest['email'],
                        'type'          => $guest['type'],
                    ]);
                }
            }

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId'        => $transaction->userId,
                'action'        => 'Save Guest Information',
                'description'   => 'Guest Information has been saved.',
            ]);

            $transaction->specialRequest = $request->special_request;
            $transaction->save();

            if ($transaction->transactionStatusId == TransactionStatus::paid()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'This order has already been paid.',
                ], 400);
            }

            // Validate availability before proceeding with payment
            if (!$bookingService->checkAvailability($transaction)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'No room available. Please try another date.',
                ], 400);
            }

            if ($request->payment_mode == 'masaya_points') {

                $masaya_points_payment = $request->masaya_points_payment;
                $payment_reference_no  = Str::random(20);
                $description           = 'Deduct ' . $request->masaya_points_payment . ' points for hotel booking (Payment Reference # ' . $payment_reference_no . ')';

                if ((new MasayaPointsService)->deduct($transaction->userId, $masaya_points_payment, $description)) {

                    $bookingService->paid($transaction, $payment_reference_no, 'Masaya Points', $masaya_points_payment, 'MP');

                    return response()->json([
                        'status'  => 'success',
                        'message' => 'Successfully Booked!',
                    ], 200);
                } else {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Not enough Masaya Points!',
                    ], 500);
                }
            } else if ($request->payment_mode == 'stripe') {

                $transaction_hotel = $transaction->transactionDeal[0]->transactionHotelDetail[0];
                $room_type         = $transaction_hotel->room->roomType;
                $hotel             = $room_type->hotel;
                $roomImages        = array_map(function ($item) {
                    return getImageResource($item['imagePath']);
                }, $room_type->roomImage->toArray());

                $sessionData = [
                    'line_items'          => [[
                        'price_data' => [
                            'currency'     => session('currency') ?? 'PHP',
                            'product_data' => [
                                'name'        => $hotel->hotelName,
                                'description' => 'From ' . date('D M d Y', strtotime($transaction_hotel->checkIn)) . ', ' .
                                    date('g:i A', strtotime($hotel->checkIn)) .
                                    ' to ' . date('D M d Y', strtotime($transaction_hotel->checkOut)) . ', ' .
                                    date('g:i A', strtotime($hotel->checkOut)) .
                                    ' (' . $transaction_hotel->count . ' ' . $room_type->type . ' ' . Str::plural('Room', $transaction_hotel->count) . ', ' .
                                    $transaction_hotel->adults . ' ' . Str::plural('Adult', $transaction_hotel->adults) . ', ' .
                                    $transaction_hotel->children . ' ' . Str::plural('Children', $transaction_hotel->children) . ')',
                                'images'      => $roomImages,
                            ],
                            'unit_amount'  => $transaction->totalPrice * 100, // Convert to cents
                        ],
                        'quantity'   => 1,
                    ]],
                    'mode'                => 'payment',
                    'payment_intent_data' => [
                        'metadata' => [
                            'transaction_id' => $transaction->id,
                            'type'           => 'hotels',
                        ],
                    ],
                    'success_url'         => url('/membership/my-account#bookings'),
                    'cancel_url'          => url('/hotels/checkout/' . Crypt::encryptString($transaction->id)),
                ];

                $session_id = $paymentGatewayService->striperCheckoutSession($sessionData);


                return response()->json([
                    'status'     => 'success',
                    'session_id' => $session_id,
                ], 200);
            }
        }
    }

    public function transaction($id)
    {

        try {
            $transaction      = Transaction::with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->with('guestInformation')->find($id);
            $masayaMultiplier = MasayaPointsSetting::first()->purchase_ratio;
            $masayaPoints     = 0;
            $nights           = 0;
            $roomIds          = [];
            foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail) {
                $nights += 1;
                $masayaPoints += $transactionHotelDetail['room']['masayaPoints'] * $transactionHotelDetail['count'];
                $noOfRooms = $transactionHotelDetail['count'];
                $adults    = $transactionHotelDetail['adults'];
                $children  = $transactionHotelDetail['children'];
                array_push($roomIds, $transactionHotelDetail['room']['id']);
            }

            $hotelId = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['hotel']['id'];
            $roomId  = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['room']['id'];

            $room  = Room::with('ratePlan.inclusion.amenity')->with('roomType.roomImage')->find($roomId);
            $hotel = Hotel::with('cancellation')->with('hotelFacility.facility.category')->with('hotelImage', function ($query) {
                $query->orderBy('isPrimary', 'ASC');
            })->find($hotelId);

            // Take the first contact number of all
            $contactNumber          = $hotel['contactNumber'];
            $contactNumber          = strtok($contactNumber, "/");
            $hotel['contactNumber'] = $contactNumber;

            return response()->json([
                'message' => 'success',
                'transaction'                      => $transaction,
                'masayaPoints'                     => $masayaPoints,
                'nights'                           => $nights,
                'adults'                           => $adults,
                'children'                         => $children,
                'noOfRooms'                        => $noOfRooms,
                'hotel'                            => $hotel,
                'room'                             => $room,
                'roomIds'                          => $roomIds,
                'roomTypeId'                       => $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['room']['roomTypeId'],
                'masayaPurchaseRatio'              => $masayaMultiplier,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getHotels(Request $request)
    {
        $hotels = Hotel::query()
            ->when($request->filled('search'), fn($query) => $query->where('hotelName', 'like', "%{$request->search}%"))
            ->when($request->filled('perPage'), fn($query) => $query->paginate($request->perPage), fn($query) => $query->paginate(15));

        return HotelResource::collection($hotels);
    }

    public function saveCustomerInformation(Request $request)
    {
        $transaction_id = $request['transaction_id'];

        // Get the transaction with hotel details to validate booking is still valid
        $transaction = Transaction::with([
            'transactionDeal.transactionHotelDetail.room.roomType.hotel'
        ])->find($transaction_id);

        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found'
            ], 404);
        }

        // Get hotel details for timezone validation
        $hotelDetail = $transaction->transactionDeal[0]->transactionHotelDetail[0] ?? null;

        if ($hotelDetail) {
            $hotel = $hotelDetail->room->roomType->hotel;
            $checkInDate = $hotelDetail->checkIn;

            // Get user's timezone for proper date/time comparison
            $userTimezone = TimezoneHelper::getUserTimezone($request);
            $currentDateTime = Carbon::now($userTimezone);
            $checkInDateCarbon = Carbon::parse($checkInDate, $userTimezone);

            // Check if current time has passed the check-in time for today's bookings
            if ($checkInDateCarbon->isToday()) {
                $hotelCheckInTime = $hotel->checkIn ?? '12:00:00';
                $checkInDateTime = Carbon::parse($checkInDateCarbon->format('Y-m-d') . ' ' . $hotelCheckInTime, $userTimezone);

                if ($currentDateTime->gte($checkInDateTime)) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'This booking is no longer valid as the check-in time has passed. Please make a new booking.'
                    ], 400);
                }
            }
        }

        GuestInformation::where('transactionId', $transaction_id)->delete();
        foreach ($request['room_guests'] as $rooms) {
            if (! is_array($rooms) && ! is_object($rooms)) {
                continue;
            }

            $rooms = array_is_list($rooms) ? $rooms : [$rooms];

            foreach ($rooms as $guest) {
                // Ensure $guest is an array or object before accessing keys
                if (! is_array($guest) && ! is_object($guest)) {
                    continue;
                }

                if ($guest['email']) {
                    GuestInformation::create([
                        'transactionId' => $transaction_id,
                        'fullName'      => $guest->full_name ?? $guest['full_name'] ?? null,
                        'email'         => $guest->email ?? $guest['email'] ?? null,
                        'type'          => 'adult',
                    ]);
                }
            }
        }

        $transaction->update([
            'additional_request' => $request['special_request_option'] ?? null,
            'specialRequest'     => $request['special_request'] ?? null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Customer information saved successfully'
        ], 200);
    }

    public function facilities()
    {
        return FacilityResource::collection(FacilityCategory::with(['facility'])->get());
    }
}
