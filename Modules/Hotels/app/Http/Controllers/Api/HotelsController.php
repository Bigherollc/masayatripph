<?php

namespace Modules\Hotels\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use App\Services\MasayaServices;
use Modules\Hotels\Services\BookingService;
use Modules\PaymentGateways\Services\PaymentGatewayService;
use Modules\Hotels\Notifications\GroupRatesNotification;
use Modules\Hotels\Transformers\HotelResource;
use Modules\Hotels\Transformers\PropertyResource;
use Modules\Hotels\Transformers\FacilityResource;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\TransactionActionHistory;
use App\Models\TransactionDeal;
use App\Models\TransactionHotelDetail;
use App\Models\TransactionStatus;
use App\Models\Facility;
use App\Models\FacilityCategory;
use App\Models\GuestInformation;
use App\Models\MemberMasayaPoint;
use App\Models\HotelPropertyType;
use App\Models\Hotel;
use App\Models\Room;
use Carbon\Carbon;
use Modules\Hotels\Transformers\BookingResource;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\MasayaPoints\Services\MasayaPointsService;

class HotelsController extends Controller
{

    public function all(Request $request)
    {
        $featured = $request->featured;

        $hotels = Hotel::query()
            ->when($request->filled('featured'), function ($query) use($featured) {
                $query->where('isFeatured',$featured);
            })
            ->orderBy('hotelName')
            ->get();

        return response()->json([
            'hotels' => HotelResource::collection($hotels)
        ], 200);
    }

    public function bookings(Request $request)
    {
        $query = TransactionHotelDetail::query()
            ->with(['hotel','transactionDeal','room.roomType.roomImage']);

        $upcoming =  $query->whereHas('transactionDeal.transaction', function ($q) {
            $q->where('userId', auth()->user()->id)
                ->where('transactionStatusId', TransactionStatus::paid());
        })->get();

        $completed =  $query->whereHas('transactionDeal.transaction', function ($q) {
            $q->where('userId', auth()->user()->id)
                ->whereIn('transactionStatusId', [TransactionStatus::used(),TransactionStatus::earn()]);
        })->get();

        $cancelled =  $query->whereHas('transactionDeal.transaction', function ($q) {
            $q->where('userId', auth()->user()->id)
                ->where('transactionStatusId', TransactionStatus::cancelled());
        })->get();

        return response()->json([
            'upcoming' => BookingResource::collection($upcoming),
            'completed' => BookingResource::collection($completed),
            'cancelled' => BookingResource::collection($cancelled)
        ], 200);
    }

    public function search(Request $request)
    {

        $startDate = null;
        $endDate = null;
        $destination = isset($request->destination->name) ? $request->destination->name : $request->destination;
        $propertyType = $request->propertyType ?? [];
        $facilities = $request->facilities ?? [];
        $ratings = $request->ratings ?? [];
        $adults = $request->adults ?? 2;
        $childrens = $request->childrens ?? 0;
        $rooms = $request->rooms ?? 1;

        session()->forget('startDate');
        session()->forget('endDate');

        if ($request->filled('dates')) {
            $dates = $request->dates;
            $startDate = Carbon::parse($dates[0]);
            if (isset($dates[1])) {
                $endDate = Carbon::parse($dates[1]);
            } else {
                $endDate = $startDate->addDay();
            }
        } else {
            $startDate = Carbon::now();
            $endDate =Carbon::now()->addDay();

        }

        session(['startDate' => $startDate->format('Y-m-d'), 'endDate' => $endDate->format('Y-m-d')]);
        
        $hotelsQuery = Hotel::query()
            ->whereHas('room', function ($query) use ($request) {
                $query->where('status', 1)
                    ->whereBetween('date', $request->input('dates'))
                    ->where('availability', '>=', $request->input('rooms', 1))
                    ->where('sellingPrice', '>', 0)
                    ->where('masayaPoints', '>', 0)
                    ->whereHas('ratePlan', function ($subQuery) {
                        $subQuery->where('status', 1);
                    });
            })
            ->whereHas('roomType', function ($query) use ($request) {
                $query->where('adultMax', '>=', $request->input('adults', 1))
                    ->where('childMax', '>=', $request->input('children', 0));
            })
            ->when($request->filled('facilities'), function ($query) use ($request) {
                $query->whereHas('hotelFacility', function ($subQuery) use ($request) {
                    $subQuery->whereIn('facilityId', $request->input('facilities'));
                });
            })
            ->whereHas('room.ratePlan')
            ->propertyType($request->input('propertyType', []))
            ->rating($request->input('ratings', []))
            ->roomPrice($request->input('minPrice', 0), $request->input('maxPrice', 999999));

        // Check if the search is for a city, hotel name, or address
        if ($request->filled('destination')) {
            $destination = strtolower($request->input('destination'));

            // Check if there are hotels available in this city
            $hasHotelsInCity = Hotel::where(function ($query) use ($destination) {
                $query->whereRaw('LOWER(city) = ?', [$destination])
                    ->orWhereRaw('LOWER(city) = ?', ["$destination city"])
                    ->orWhereRaw('LOWER(city) = ?', ["city of $destination"]);
                })
                ->whereHas('room', function ($query) use ($request) {
                    $query->where('status', 1)
                        ->whereBetween('date', $request->input('dates'))
                        ->where('availability', '>=', $request->input('rooms', 1))
                        ->where('sellingPrice', '>', 0)
                        ->where('masayaPoints', '>', 0)
                        ->whereHas('ratePlan', function ($subQuery) {
                            $subQuery->where('status', 1);
                        });
                })
                ->whereHas('roomType', function ($query) use ($request) {
                    $query->where('adultMax', '>=', $request->input('adults', 1))
                        ->where('childMax', '>=', $request->input('children', 0));
                })
                ->when($request->filled('facilities'), function ($query) use ($request) {
                    $query->whereHas('hotelFacility', function ($subQuery) use ($request) {
                        $subQuery->whereIn('facilityId', $request->input('facilities'));
                    });
                })
                ->whereHas('room.ratePlan')
                ->propertyType($request->input('propertyType', []))
                ->rating($request->input('ratings', []))
                ->roomPrice($request->input('minPrice', 0), $request->input('maxPrice', 999999))
                ->exists();

            if ($hasHotelsInCity) {
                // Search by city **only if there are available hotels in the city**
                $hotelsQuery->where(function ($query) use ($destination) {
                    $query->whereRaw('LOWER(city) = ?', [$destination])
                        ->orWhereRaw('LOWER(city) = ?', ["$destination city"])
                        ->orWhereRaw('LOWER(city) = ?', ["city of $destination"]);
                    });
            } else {
                // If no hotels in that city, search by hotel name
                $hasHotelsByName = Hotel::whereRaw('LOWER(hotelName) LIKE ?', ["%{$destination}%"])->exists();

                if ($hasHotelsByName) {
                    $hotelsQuery->whereRaw('LOWER(hotelName) LIKE ?', ["%{$destination}%"]);
                } else {
                    // If no hotels in city and no exact hotel name match, search by address
                    $hotelsQuery->whereRaw('LOWER(address) LIKE ?', ["%{$destination}%"]);
                }
            }
        }

        // Get paginated results
        $hotels = $hotelsQuery->paginate(12);


        $propertyTypes = HotelPropertyType::withCount('hotel')->get();
        $facilities = FacilityCategory::with(['facility'])->get();

        return response()->json([
            'message' => 'success',
            'hotels' => [
                'data' => HotelResource::collection($hotels),
                'current_page' => $hotels->currentPage(),
                'per_page' => $hotels->perPage(),
                'total' => $hotels->total(),
                'last_page' => $hotels->lastPage(),
                'next_page_url' => $hotels->nextPageUrl(),
                'prev_page_url' => $hotels->previousPageUrl(),
            ],
            'propertyTypes' => PropertyResource::collection($propertyTypes),
            'facilities' => FacilityResource::collection($facilities)
        ], 200);

    }

    public function groupRates(Request $request)
    {
        $details = [
            'subject' => 'Exclusive Group Rates',
            'name' => $request->name,
            'email' => $request->email,
            'group' => $request->group,
            'phone' => $request->phone,
            'destination' => $request->destination,
            'dates' => count($request->dates) > 0 ? implode(' to ', $request->dates) : null,
            'adults' => $request->adults,
            'childrens' => $request->childrens,
            'rooms' => $request->rooms
        ];

        Notification::route('mail', env('BOOKING_EMAIL'))->notify(new GroupRatesNotification($details));

        return response()->json(['message' => 'Your email has been successfully sent to the admins. We will get back to you shortly.'],200);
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
                'hotelImage' => function ($query) {
                    $query->orderBy('isPrimary', 'DESC');
                }
            ])->where('id', $id)->firstOrFail();

            // Date filtering
            $startDate = $request->filled('startDate') 
                ? \Carbon\Carbon::parse($request->input('startDate'))->format('Y-m-d') 
                : \Carbon\Carbon::today()->format('Y-m-d');

            $endDate = $request->filled('endDate') 
                ? \Carbon\Carbon::parse($request->input('endDate'))->format('Y-m-d') 
                : null;

            // Query to fetch available rooms with the specified conditions
            $roomsQuery = Room::query()
                ->where('hotelId', $id)
                ->where('status', 1)
                ->where('availability', '>=', $request->rooms)
                ->where('sellingPrice', '>', 0)
                ->where('masayaPoints', '>', 0)
                ->whereHas('ratePlan', function ($query) {
                    $query->where('status', 1);
                })
                ->whereHas('roomType', function ($query) use ($request) {
                    $query->where('status', 1)
                        ->where('adultMax', '>=', $request->adults)
                        ->where('childMax', '>=', $request->children);
                })
                ->whereHas('roomType.roomImage')
                ->with([
                    'ratePlan.inclusion.amenity',
                    'discountRate',
                    'roomType.roomImage' => function ($query) {
                        $query->orderBy('isPrimary', 'DESC');
                    }
                ])
                ->whereDate('date', '>=', $startDate);

            if ($endDate) {
                $roomsQuery->whereDate('date', '<=', $endDate);
            }

            // Apply groupBy & price aggregation
            $roomsQuery->groupBy('roomTypeId', 'ratePlanId')
                ->select('*', 
                    DB::raw('MIN(sellingPrice) as price'), 
                    DB::raw('MIN(masayaPoints) as masayaPoints')
                )
                ->orderBy('price');

            // Fetch rooms
            $rooms = $roomsQuery->get();

            // Fetch facility categories related to the hotel
            $categories = FacilityCategory::whereHas('facility.hotelFacility', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })->get();

            // Apply sorting if provided
            if ($request->filled('sortBy')) {
                $sort = explode('|', $request->input('sortBy'));
                $rooms = ($sort[1] === 'asc') ? $rooms->sortBy('price') : $rooms->sortByDesc('price');
            }

            return response()->json([
                'message' => 'success',
                'hotel' => $hotel,
                'rooms' => $rooms,
                'categories' => $categories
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

            // Validate required inputs
            $request->validate([
                'roomTypeId' => 'required|integer',
                'ratePlanId' => 'required|integer',
                'startDate' => 'required|date',
                'endDate' => 'nullable|date|after_or_equal:startDate',
                'total_rooms' => 'required|integer|min:1'
            ]);

            // Parse start and end dates
            $startDate = Carbon::parse($request->input('startDate'))->format('Y-m-d');
            $endDate = Carbon::parse($request->input('endDate'))->format('Y-m-d');
            $nights = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate));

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

            $room = $details->first();
            $price = 0;
            $discount = 0;
            $masayaPoints = 0;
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
                    'date' => $detail->date,
                    'price' => $masayaServices->convert($sellingPrice),
                ];

                $masayaPoints += $detail->masayaPoints;
            }

            // Calculate total price for selected rooms (multiply by total rooms selected)
            $price *= $request->input('total_rooms');

            return response()->json([
                'message' => 'success',
                'details' => $details,
                'room' => $room,
                'nights' => $nights,
                'converted' => $masayaServices->convertValue($price),
                'originalPrice' => $price,
                'minimumAvailability' => $room->availability,
                'currency' => Session::get('currency'),
                'discount' => $discount,
                'masayaPoints' => $masayaPoints,
                'selectedRooms' => $selectedRooms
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
            if($dates[1] == null){
                $dates[1] = \Carbon\Carbon::parse($dates[0])->addDay()->format('Y-m-d');
            }

            $addToCart = TransactionStatus::cart();
            $transaction = new Transaction([
                'userId' => auth()->user()->id,
                // 'transactionNumber' => $this->generateTransactionNo(),
                'transactionStatusId' => $addToCart,
                'addedToCart' => date('Y-m-d'),
                'totalPrice' => $request->input('original_sub_total'),
                'unitPrice' => $request->input('original_sub_total'),
            ]);
            $transaction->save();

            $transactionTypeId = TransactionType::where('transactionType', 'Hotel')->first()->id;
            $transactionDeal = new TransactionDeal([
                'transactionId' => $transaction->id,
                'transactionTypeId' => $transactionTypeId,
            ]);
            $transactionDeal->save();

            for($x=0; $x<count($request->input('rooms')); $x++)
            {
                $room = Room::find($request->input('rooms')[$x]);

                if($room->availability < $request->input('total_rooms'))
                {
                    DB::rollBack();

                    return response()->json([
                        'status' => 'error',
                        'message' => 'Quantity exceed the availability of room for the selected date(s), available rooms are '.$room->availability.'.'
                    ],500);
                }

                TransactionHotelDetail::create([
                    'transactionDealsId' => $transactionDeal->id,
                    'roomId' => $request->input('rooms')[$x],
                    'count' => $request->input('total_rooms'),
                    'hotelId' => $room->hotelId,
                    'adults' => $request->input('adults'),
                    'children' => $request->input('children'),
                    'checkIn' => $dates[0],
                    'checkOut' => $dates[1],
                ]);

                TransactionActionHistory::create([
                    'transactionId' => $transaction->id,
                    'userId' => Auth::id(),
                    'action' => 'Added to Cart',
                    'description' => 'Hotel Room has been added to cart'
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully Booked!',
                'checkout_url' => url('/hotels/checkout/'.Crypt::encryptString($transaction->id))
            ],200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ],500);
        }
    }


    public function processBooking(Request $request, PaymentGatewayService $paymentGatewayService, BookingService $bookingService)
    {

        $transaction = Transaction::with([
            'transactionDeal.transactionHotelDetail.room.roomType' => function ($query) {
                $query->with(['roomImage', 'hotel']);
            }
        ])->with('guestInformation')->find($request->transaction_id);


        if($transaction){

            //lets delete old guest information first
            GuestInformation::where('transactionId',$transaction->id)->delete();
            foreach ($request->room_guests as $key => $rooms) {
                foreach ($rooms as $key => $guest) {
                    GuestInformation::create([
                        'transactionId' => $transaction->id,
                        'fullName' => $guest['full_name'],
                        'email' => $guest['email'],
                        'type' =>  $guest['type']
                    ]);
                }
            }

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => $transaction->userId,
                'action' => 'Save Guest Information',
                'description' => 'Guest Information has been saved.'
            ]);

            $transaction->specialRequest = $request->special_request;
            $transaction->save();

            if($request->payment_mode =='masaya_points'){

                $masaya_points_payment = $request->masaya_points_payment;
                $payment_reference_no = Str::random(20);
                $description =  'Deduct '.$request->masaya_points_payment.' points for hotel booking (Payment Reference # '.$payment_reference_no.')';

                if((new MasayaPointsService)->deduct($transaction->userId,$masaya_points_payment,$description)){

                    $bookingService->paid($transaction, $payment_reference_no,'Masaya Points',$masaya_points_payment,'MP');

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Successfully Booked!'
                    ],200);

                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Not enough Masaya Points!'
                    ],500);
                }

            } else if($request->payment_mode == 'stripe'){

                $transaction_hotel = $transaction->transactionDeal[0]->transactionHotelDetail[0];
                $room_type =  $transaction_hotel->room->roomType;
                $hotel =  $room_type->hotel;
                $roomImages = array_map(function ($item) {
                    return getImageResource($item['imagePath']);
                }, $room_type->roomImage->toArray());

                $sessionData = [
                    'line_items' => [[
                        'price_data' => [
                            'currency' => session('currency') ?? 'PHP',
                            'product_data' => [
                                'name' => $hotel->hotelName,
                                'description' => 'From ' . date('D M d Y', strtotime($transaction_hotel->checkIn)) . ', ' .
                                                 date('g:i A', strtotime($hotel->checkIn)) .
                                                 ' to ' . date('D M d Y', strtotime($transaction_hotel->checkOut)) . ', ' .
                                                 date('g:i A', strtotime($hotel->checkOut)) .
                                                 ' (' . $transaction_hotel->count . ' '.$room_type->type. ' ' . Str::plural('Room', $transaction_hotel->count) . ', ' .
                                                 $transaction_hotel->adults . ' ' . Str::plural('Adult', $transaction_hotel->adults). ', ' .
                                                 $transaction_hotel->children . ' ' . Str::plural('Children', $transaction_hotel->children) . ')',
                                'images' => $roomImages,
                            ],
                            'unit_amount' => $transaction->totalPrice * 100, // Convert to cents
                        ],
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'payment_intent_data' => [
                        'metadata' => [
                            'transaction_id' => $transaction->id,
                            'type' => 'hotels'
                        ],
                    ],
                    'success_url' => url('/membership/my-account#bookings'),
                    'cancel_url' => url('/hotels/checkout/' . Crypt::encryptString($transaction->id)),
                ];


                $session_id = $paymentGatewayService->striperCheckoutSession($sessionData);

                return response()->json([
                    'status' => 'success',
                    'session_id' => $session_id
                ],200);
            }
        }

    }

    public function transaction($id){

        try {
            $transaction = Transaction::with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->with('guestInformation')->find($id);

            $masayaPoints = 0;
            $nights = 0;
            $roomIds = [];
            foreach($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail)
            {
                $nights += 1;
                $masayaPoints += $transactionHotelDetail['room']['masayaPoints'] * $transactionHotelDetail['count'];
                $noOfRooms = $transactionHotelDetail['count'];
                $adults = $transactionHotelDetail['adults'];
                $children = $transactionHotelDetail['children'];
                array_push($roomIds, $transactionHotelDetail['room']['id']);
            }

            $hotelId = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['hotel']['id'];
            $roomId = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['room']['id'];

            $room = Room::with('ratePlan.inclusion.amenity')->with('roomType.roomImage')->find($roomId);
            $hotel = Hotel::with('cancellation')->with('hotelFacility.facility.category')->with('hotelImage', function($query){
                    $query->orderBy('isPrimary', 'ASC');
            })->find($hotelId);

            // Take the first contact number of all
            $contactNumber = $hotel['contactNumber'];
            $contactNumber = strtok($contactNumber, "/");
            $hotel['contactNumber'] = $contactNumber;

            return response()->json(['message' => 'success',
                'transaction' => $transaction,
                'masayaPoints' => $masayaPoints,
                'nights' => $nights,
                'adults' => $adults,
                'children' => $children,
                'noOfRooms' => $noOfRooms,
                'hotel' => $hotel,
                'room' => $room,
                'roomIds' => $roomIds,
                'roomTypeId' => $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['room']['roomTypeId']
            ],200);
        }
        catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ],500);
        }
    }

    public function getHotels(Request $request) {
        $hotels = Hotel::query()
            ->when($request->filled('search'), fn($query) => $query->where('hotelName', 'like', "%{$request->search}%"))
            ->when($request->filled('perPage'), fn($query) => $query->paginate($request->perPage), fn($query) => $query->paginate(15));

        return HotelResource::collection($hotels);
    }

    public function saveCustomerInformation(Request $request) {

        $transaction_id = $request['transaction_id'];

        GuestInformation::where('transactionId',$transaction_id)->delete();
        foreach ($request['room_guests'] as $rooms) {
            if (!is_array($rooms) && !is_object($rooms)) {
                continue;
            }

            // Convert object to an array if needed
            $rooms = is_object($rooms) ? [$rooms] : $rooms;

            foreach ($rooms as $guest) {
                // Ensure $guest is an array or object before accessing keys
                if (!is_array($guest) && !is_object($guest)) {
                    continue;
                }

                GuestInformation::create([
                    'transactionId' => $transaction_id,
                    'fullName' => $guest->full_name ?? $guest['full_name'] ?? null,
                    'email' => $guest->email ?? $guest['email'] ?? null,
                    'type' => 'adult'
                ]);
            }
        }


        $transaction  = Transaction::find($transaction_id);
        $transaction->update([
            'additional_request' => $request['special_request_option'] ?? null,
            'specialRequest' => $request['special_request'] ?? null,
        ]);
    }

    public function facilities ()
    {
        return FacilityResource::collection(FacilityCategory::with(['facility'])->get());
    }
}
