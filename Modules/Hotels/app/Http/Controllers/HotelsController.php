<?php

namespace Modules\Hotels\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\CancellationPolicy;
use App\Models\GeneralSetting;
use App\Models\Hotel;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Services\MasayaServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Modules\EmailTemplates\Events\HotelBooking;
use Modules\Hotels\Repositories\HotelRepository;
use Modules\PaymentGateways\Models\PaymentGateway;
use Modules\PaymentGateway\Models\PaymentMethod;
use Modules\Preference\Models\Currency;
use GuzzleHttp\Exception\ClientException;

class HotelsController extends Controller
{
    protected $hotelRepository;

    public function __construct(HotelRepository $hotelRepository)
    {
        $this->hotelRepository = $hotelRepository;
        // $this->middleware(['permission:hotels list,admin'])->only('index');
        // $this->middleware(['permission:hotels show,admin'])->only(['show','customerInformation']);
        // $this->middleware(['permission:hotels booking,admin'])->only(['booking', 'room']);
        // $this->middleware(['permission:hotels checkout,admin'])->only('checkout');
    }

    public function index(Request $request)
    {
        $startDate = $request->input('startDate') ?: Carbon::today()->format('Y-m-d');
        $endDate   = $request->input('endDate') ?: Carbon::parse($startDate)->addDay()->format('Y-m-d');

        $data = [
            "destination" => $request->input('destination', ''),
            "startDate"   => $startDate,
            "endDate"     => $endDate,
            "adults"      => (int) $request->input('adults', 2),
            "children"    => (int) $request->input('children', 0),
            "rooms"       => (int) $request->input('rooms', 1),
        ];
        return view('hotels::index', compact('data'));
    }

    public function booking($id)
    {

        $token = Auth::user()->createToken('auth_token')->plainTextToken;
        $id    = Crypt::decryptString($id);

        $client   = new \GuzzleHttp\Client();
        $response = $client->request('GET', config('app.url') . '/api/customer/book/hotel/details/' . $id, [
            'headers' => [
                'Accept'        => 'application/json',
                'Authorization' => 'Bearer ' . $token,
            ],
        ]);

        $transaction = json_decode($response->getBody()->getContents(), true);

        $response = $client->request('GET', config('app.url') . '/api/public/room/reviews/' . $transaction['room']['roomTypeId'], [
            'headers' => [
                'Accept'        => 'application/json',
                'Authorization' => 'No Auth',
            ],
        ]);
        $reviews = json_decode($response->getBody()->getContents(), true);

        $cleanliness   = ($reviews['reviews'][0]['cleanliness'] / 5) * 100;
        $facilities    = ($reviews['reviews'][0]['facilities'] / 5) * 100;
        $valueForMoney = ($reviews['reviews'][0]['valueForMoney'] / 5) * 100;
        $service       = ($reviews['reviews'][0]['service'] / 5) * 100;
        $location      = ($reviews['reviews'][0]['location'] / 5) * 100;
        $noOfReviews   = count($reviews['hotelUserReviews']);

        $paid              = TransactionStatus::paid();
        $used              = TransactionStatus::used();
        $earn              = TransactionStatus::earn();
        $cancelled         = TransactionStatus::cancelled();
        $cancelledByMasaya = TransactionStatus::cancelledByMasaya();

        return view('hotels::booking', [
            'transaction'       => $transaction['transaction'],
            'masayaPoints'      => $transaction['masayaPoints'],
            'nights'            => $transaction['nights'],
            'noOfRooms'         => $transaction['noOfRooms'],
            'hotel'             => $transaction['hotel'],
            'room'              => $transaction['room'],
            'reviews'           => $reviews,
            'noOfReviews'       => $noOfReviews,
            'paid'              => $paid,
            'used'              => $used,
            'earn'              => $earn,
            'cancelled'         => $cancelled,
            'cancelledByMasaya' => $cancelledByMasaya,
            'cleanliness'       => $cleanliness,
            'facilities'        => $facilities,
            'valueForMoney'     => $valueForMoney,
            'service'           => $service,
            'location'          => $location,
        ]);
    }

    public function checkout($id, Request $request)
    {

        try {
            if (Auth::check() && ! Auth::user()->isCustomer()) {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $token      = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::user()->id;
            $id         = Crypt::decryptString($id);
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $response   = $client->request('GET', config('app.url') . '/api/customer/profile/' . $customerId, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $profile = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/hotels/transaction/' . $id, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $transaction = json_decode($response->getBody()->getContents(), true);
            if ($transaction['transaction']['transactionStatusId'] == TransactionStatus::paid()) {

                return redirect()->to('/hotels/booking/details/' . Crypt::encryptString($transaction['transaction']['id']));
            }

            $response = $client->request('GET', config('app.url') . '/api/public/room/reviews/' . $transaction['roomTypeId'], [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'No Auth',
                ],
            ]);

            $reviews     = json_decode($response->getBody()->getContents(), true);
            $noOfReviews = count($reviews['hotelUserReviews']);
            // return $transaction['room'];

            $payment_gateways   = PaymentGateway::select('gateway', 'active')->get();
            $paymentMethods     = PaymentMethod::where('active_status', 1)->pluck('method');
            $userPlan           = optional(Auth::user()?->plan)->name ?? 'Bronze';
            // $membershipDiscount = Auth::user()->hasMembership() ? 10 : 0;
            $membershipDiscount = Auth::user()->hasMembership() ? $this->getMembershipDiscount() : 0;
            $currency =  session('currency', 'PHP');
            $currency_rate = 1;
            if ($currency !== 'PHP') {
                $currencyRate = Currency::where('code', $currency)->first();
                $currency_rate = $currencyRate ? $currencyRate->convert_rate : 1;
            }

            $transaction_data = Transaction::find($transaction['transaction']['id']);

            $room = $transaction['room'] ?? null;
            if ($room) {
                $sellingPriceOriginal = $room['sellingPrice'];
                // $convertedPrice = $sellingPriceOriginal * $currency_rate;
                $masayaServices = new MasayaServices;
                $convertedPrice = $masayaServices->convertValue($sellingPriceOriginal, $currency);

                $transaction['transaction']['unitPrice']  = $convertedPrice;
                $transaction['transaction']['totalPrice'] = $convertedPrice * $transaction['nights'] * $transaction['noOfRooms'];
                $transaction_data->unitPrice  = $convertedPrice;
                $transaction_data->totalPrice = $convertedPrice * $transaction['nights'] * $transaction['noOfRooms'];
                $transaction_data->currency = $currency;
                $transaction_data->save();
            }

            return view('hotels::checkout', [
                'profile'             => $profile['profile'],
                'transaction'         => $transaction['transaction'],
                'masayaPoints'        => $transaction['masayaPoints'],
                'nights'              => $transaction['nights'],
                'adults'              => $transaction['adults'],
                'children'            => $transaction['children'],
                'noOfRooms'           => $transaction['noOfRooms'],
                'hotel'               => $transaction['hotel'],
                'room'                => $transaction['room'],
                'reviews'             => $reviews,
                'noOfReviews'         => $noOfReviews,
                'payment_gateways'    => $payment_gateways,
                'payment_methods'     => $paymentMethods,
                'coupons'             => $request->user()->coupons,
                'cancellationPolicy'  => CancellationPolicy::where('hotelId', $transaction['hotel']['id'])->first(),
                'user'                => auth()->user(),
                'masayaPurchaseRatio' => $transaction["masayaPurchaseRatio"],
                'membershipDiscount'  => $membershipDiscount,
                'currency'            => $currency,
            ]);
        } catch (ClientException $e) {
            dd($e);
            throw new \Exception($e->getMessage());
        }

        return view('hotels::checkout');
    }

    private function getMembershipDiscount()
    {
        $membershipSettingPrefix = strtolower(Auth::user()->membership()->latest()->first()->plan->name) . '_discount';
        $generalSetting = GeneralSetting::where('category', 'membership_settings')->first();

        return $generalSetting->payload[$membershipSettingPrefix] ?? 0;
    }

    public function show($id, Request $request)
    {
        try {
            // Decrypt the hotel ID
            // $id = Crypt::decryptString($id);

            $hotel = Hotel::where('slug', $id)->first();
            if ($hotel) {
                $id = $hotel->id;
            } else {
                $id = Crypt::decryptString($id);
                $hotel = Hotel::findOrFail($id);
                return redirect()->to(
                    url('/hotels' . $hotel->slug),
                    301
                );
            }


            // Fetch hotel details and reviews using repository
            $hotelData = $this->hotelRepository->getHotelDetails($id, $request);
            $reviews   = $this->hotelRepository->getHotelReviews($id);

            // Translate Hotel Data
            $masayaServices = app(MasayaServices::class);
            $hotelData['hotel']['hotelName'] = $masayaServices->translateContent('hotel', $hotelData['hotel']['id'], 'title', $hotelData['hotel']['hotelName']);
            $hotelData['hotel']['description'] = $masayaServices->translateContent('hotel', $hotelData['hotel']['id'], 'description', $hotelData['hotel']['description']);

            // Cancellation Policy
            if (!empty($hotelData['hotel']['cancellation']) && isset($hotelData['hotel']['cancellation'][0])) {
                $hotelData['hotel']['cancellation'][0]['policy'] = $masayaServices->translateContent('hotel', $hotelData['hotel']['id'], 'cancellation_policy', $hotelData['hotel']['cancellation'][0]['policy']);
            }

            // Terms
            if (!empty($hotelData['hotel']['terms_and_conditions']) && isset($hotelData['hotel']['terms_and_conditions'][0])) {
                $hotelData['hotel']['terms_and_conditions'][0]['termsAndConditions'] = $masayaServices->translateContent('hotel', $hotelData['hotel']['id'], 'terms_and_conditions', $hotelData['hotel']['terms_and_conditions'][0]['termsAndConditions']);
            }

            // Process each room
            foreach ($hotelData['rooms'] as $index => $room) {
                $hotelData['rooms'][$index]['userRating'] = 0;
                $hotelData['rooms'][$index]['image']      = getImageResource($room->roomType->roomImage[0]->imagePath ?? '');

                // Assign user rating if roomTypeId matches
                foreach ($reviews['roomReviews'] as $roomReview) {
                    if ($room['roomTypeId'] == ($roomReview['roomTypeId'] ?? null)) {
                        $hotelData['rooms'][$index]['userRating'] = $roomReview['userRating'];
                        break;
                    }
                }
            }

            // Return the view with hotel details
            return view('hotels::hotel', [
                'hotel'      => $hotelData['hotel'],
                'rooms'      => $hotelData['rooms'],
                'categories' => $hotelData['categories'],
                'reviews'    => $reviews,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(
                url('/'),
                301
            );
            // throw new \Exception($e->getMessage());
        }
    }

    public function room($id, Request $request)
    {
        try {
            $id = Crypt::decryptString($id);

            // Fetch Room Details
            $room = $this->fetchFromApi('/api/public/room/details/' . $id, [
                'dates' => $request->input('dates') ?? null,
            ]);

            if (! $room || empty($room['room'])) {
                throw new \Exception('Room details not found.');
            }

            // Fetch Room Reviews
            $roomTypeId = $room['room'][0]['roomTypeId'];
            $reviews    = $this->fetchFromApi('/api/public/room/reviews/' . $roomTypeId);

            // Calculate Ratings (Handle cases where values may not exist)
            $cleanliness   = isset($reviews['reviews'][0]['cleanliness']) ? ($reviews['reviews'][0]['cleanliness'] / 5) * 100 : 0;
            $facilities    = isset($reviews['reviews'][0]['facilities']) ? ($reviews['reviews'][0]['facilities'] / 5) * 100 : 0;
            $valueForMoney = isset($reviews['reviews'][0]['valueForMoney']) ? ($reviews['reviews'][0]['valueForMoney'] / 5) * 100 : 0;
            $service       = isset($reviews['reviews'][0]['service']) ? ($reviews['reviews'][0]['service'] / 5) * 100 : 0;
            $location      = isset($reviews['reviews'][0]['location']) ? ($reviews['reviews'][0]['location'] / 5) * 100 : 0;
            $noOfReviews   = isset($reviews['hotelUserReviews']) ? count($reviews['hotelUserReviews']) : 0;

            // Fetch Available Dates for Room
            $ratePlanId = $room['room'][0]['ratePlanId'];
            $dates      = $this->fetchFromApi("/api/public/room/dates/{$roomTypeId}/{$ratePlanId}", [
                'currency' => session()->get('currency', 'PHP'),
            ]);

            // Fetch Room Availability Computation
            $computation = $this->fetchFromApi('/api/hotels/room/available', [
                'startDate'  => session('startDate'),
                'endDate'    => session('endDate'),
                'roomTypeId' => $roomTypeId,
                'ratePlanId' => $ratePlanId,
                'currency'   => session()->get('currency', 'PHP'),
                'noOfRooms'  => 1,
            ]);

            // Compute Points Using Formula
            $contractPrice    = optional($room['room'][0])['contractPrice'] ?? 0;
            $markupPercentage = optional($room['room'][0])['markupPercentage'] ?? 0;
            $markupValue      = ($markupPercentage / 100) * $contractPrice;
            $points           = ($contractPrice + $markupValue) / 1.2;

            return view('hotels::room', [
                'room'            => $room['room'],
                'reviews'         => $reviews,
                'cleanliness'     => $cleanliness,
                'facilities'      => $facilities,
                'valueForMoney'   => $valueForMoney,
                'service'         => $service,
                'location'        => $location,
                'isAuthor'        => 0,
                'noOfReviews'     => $noOfReviews,
                'dates'           => $dates,
                'computation'     => $computation,
                'hotel'           => $room['room'][0]['hotel'],
                'minPrice'        => $room['minPrice'] ?? 0,
                'minMasayaPoints' => round($points),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function customerInformation($id)
    {
        try {
            if (Auth::check() && ! Auth::user()->isCustomer()) {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $token      = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::user()->id;
            $id         = Crypt::decryptString($id);

            $client   = new \GuzzleHttp\Client();
            $response = $client->request('GET', config('app.url') . '/api/customer/profile/' . $customerId, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $profile = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/hotels/transaction/' . $id, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $transaction = json_decode($response->getBody()->getContents(), true);

            if ($transaction['transaction']['transactionStatusId'] == TransactionStatus::paid()) {
                return redirect()->to('/hotels/booking/details/' . Crypt::encryptString($transaction['transaction']['id']));
            }

            $response = $client->request('GET', config('app.url') . '/api/public/room/reviews/' . $transaction['roomTypeId'], [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'No Auth',
                ],
            ]);
            $reviews     = json_decode($response->getBody()->getContents(), true);
            $noOfReviews = count($reviews['hotelUserReviews']);

            $payment_gateways = PaymentGateway::select('gateway', 'active')->get();

            return view('hotels::checkout.customer-information', [
                'profile'          => $profile['profile'],
                'transaction'      => $transaction['transaction'],
                'masayaPoints'     => $transaction['masayaPoints'],
                'nights'           => $transaction['nights'],
                'adults'           => $transaction['adults'],
                'children'         => $transaction['children'],
                'noOfRooms'        => $transaction['noOfRooms'],
                'hotel'            => $transaction['hotel'],
                'room'             => $transaction['room'],
                'reviews'          => $reviews,
                'noOfReviews'      => $noOfReviews,
                'payment_gateways' => $payment_gateways,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

        return view('hotels::checkout.customer-information');
    }

    /**
     * Helper function to fetch data from an API endpoint
     */
    private function fetchFromApi(string $endpoint, array $query = []): array
    {
        try {
            $client   = new \GuzzleHttp\Client();
            $response = $client->request('GET', config('app.url') . $endpoint, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'No Auth',
                ],
                'query'   => $query,
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            return [];
        }
    }

    public function paymentInformation() {}
    public function bookingConfirmed() {}

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $hotel = Hotel::find(Crypt::decryptString($id));

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Delete Hotel',
                'description' => 'Deleted ' . $hotel->hotelName . ' in Hotels',
            ]);

            $hotel->delete();

            DB::commit();

            return redirect()->back()->withInput()->with([
                'success' => 'Hotel Deleted!',
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with([
                'error' => $e->getMessage(),
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function bulkDelete($ids)
    {
        try {
            DB::beginTransaction();

            $ids = explode(',', $ids);

            foreach ($ids as $id) {
                $hotel = Hotel::find($id);

                ActionHistory::create([
                    'userId' => auth()->id(),
                    'action' => 'Delete Hotel',
                    'description' => 'Deleted ' . $hotel->hotelName . ' in Hotels',
                ]);

                $hotel->delete();
            }

            DB::commit();

            return redirect()->back()->withInput()->with([
                'success' => 'Selected Hotels Deleted!',
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with([
                'error' => $e->getMessage(),
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function setFeature($id)
    {
        try {
            DB::beginTransaction();

            $hotel = Hotel::find(Crypt::decryptString($id));

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Feature Hotel',
                'description' => $hotel->isFeatured ? 'Remove' : 'Set' . " {$hotel->hotelName} as featured hotel",
            ]);

            $hotel->isFeatured = $hotel->isFeatured === 1 ? 0 : 1;
            $hotel->save();

            DB::commit();

            return redirect()->back()->withInput()->with([
                'success' => 'Hotel ' . ($hotel->isFeatured ? 'set' : 'removed') . ' as featured!',
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with([
                'error' => $e->getMessage(),
                'pageType' => 'withHeader',
            ]);
        }
    }
}
