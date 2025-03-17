<?php

namespace Modules\Hotels\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Services\MasayaServices;
use Modules\PaymentGateways\Models\PaymentGateway;
use App\Models\TransactionStatus;


class HotelsController extends Controller
{

    public function index()
    {
        return view('hotels::index');
    }


    public function booking($id)
    {

        $token = Auth::user()->createToken('auth_token')->plainTextToken;
        $id = Crypt::decryptString($id);

        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', config('app.url'). '/api/customer/book/hotel/details/' . $id,[
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $token,
            ]
        ]);

        $transaction = json_decode($response->getBody()->getContents(),true);

        $response = $client->request('GET', config('app.url'). '/api/public/room/reviews/' . $transaction['room']['roomTypeId'] ,[
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'No Auth',
            ]
        ]);
        $reviews = json_decode($response->getBody()->getContents(),true);

        $cleanliness = ($reviews['reviews'][0]['cleanliness'] / 5) * 100;
        $facilities = ($reviews['reviews'][0]['facilities'] / 5) * 100;
        $valueForMoney = ($reviews['reviews'][0]['valueForMoney'] / 5) * 100;
        $service = ($reviews['reviews'][0]['service'] / 5) * 100;
        $location = ($reviews['reviews'][0]['location'] / 5) * 100;
        $noOfReviews = count($reviews['hotelUserReviews']);

        $paid = TransactionStatus::paid();
        $used = TransactionStatus::used();
        $earn = TransactionStatus::earn();
        $cancelled = TransactionStatus::cancelled();
        $cancelledByMasaya = TransactionStatus::cancelledByMasaya();

        return view('hotels::booking', [
            'transaction' => $transaction['transaction'],
            'masayaPoints' => $transaction['masayaPoints'],
            'nights' => $transaction['nights'],
            'noOfRooms' => $transaction['noOfRooms'],
            'hotel' => $transaction['hotel'],
            'room' => $transaction['room'],
            'reviews' => $reviews,
            'noOfReviews' => $noOfReviews,
            'paid' => $paid,
            'used' => $used,
            'earn' => $earn,
            'cancelled' => $cancelled,
            'cancelledByMasaya' => $cancelledByMasaya,
            'cleanliness' => $cleanliness,
            'facilities' => $facilities,
            'valueForMoney' => $valueForMoney,
            'service' => $service,
            'location' => $location,
        ]);
    }

    public function checkout($id, Request $request)
    {

       // return $this->customerInformation($id);

        try
        {
            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }


            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::user()->id;
            $id = Crypt::decryptString($id);

            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', config('app.url'). '/api/customer/profile/' . $customerId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);

            $profile = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', config('app.url'). '/api/hotels/transaction/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);

            $transaction = json_decode($response->getBody()->getContents(),true);


            if($transaction['transaction']['transactionStatusId'] == TransactionStatus::paid()){

                return redirect()->to('/hotels/booking/details/'.Crypt::encryptString($transaction['transaction']['id']));
            }

            $response = $client->request('GET', config('app.url'). '/api/public/room/reviews/' . $transaction['roomTypeId'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);
            $reviews = json_decode($response->getBody()->getContents(),true);
            $noOfReviews = count($reviews['hotelUserReviews']);


            $payment_gateways = PaymentGateway::select('gateway','active')->get();

            return view('hotels::checkout', [
                'profile' => $profile['profile'],
                'transaction' => $transaction['transaction'],
                'masayaPoints' => $transaction['masayaPoints'],
                'nights' => $transaction['nights'],
                'adults' => $transaction['adults'],
                'children' => $transaction['children'],
                'noOfRooms' => $transaction['noOfRooms'],
                'hotel' => $transaction['hotel'],
                'room' => $transaction['room'],
                'reviews' => $reviews,
                'noOfReviews' => $noOfReviews,
                'payment_gateways' => $payment_gateways,
                'coupons' => $request->user()->coupons
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

        return view('hotels::checkout');
    }


    public function show($id, Request $request)
    {
        try {
            $id = Crypt::decryptString($id);
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', config('app.url') . '/api/hotels/details/' . $id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],'query' => [
                    'startDate' => $request->startDate ?? null,
                    'endDate' => $request->endDate ?? null,
                    'adults' => !is_null($request->adults) ? $request->adults : 2,
                    'children' => !is_null($request->children) ? $request->children : 0,
                    'rooms' => !is_null($request->rooms) ? $request->rooms : 1,
                ]
            ]);

            $hotel = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', config('app.url') . '/api/public/hotel/reviews/' . $id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);
            $reviews = json_decode($response->getBody()->getContents(),true);

            $masayaService = new MasayaServices();
            $ctr = 0;
            foreach($hotel['rooms'] as $room)
            {
                $hotel['rooms'][$ctr]['userRating'] = 0;
                $hotel['rooms'][$ctr]['encrypted_id'] =  Crypt::encryptString($room['id']);
                $hotel['rooms'][$ctr]['image'] = getImageResource($room['room_type']['room_image'][0]['imagePath']);
                $hotel['rooms'][$ctr]['converted_price'] = $masayaService->convert($room['price'])->format();
                foreach($reviews['roomReviews'] as $roomReview)
                {
                    if($room['roomTypeId'] == $roomReview['roomTypeId'])
                    {
                        $hotel['rooms'][$ctr]['userRating'] = $roomReview['userRating'];
                    }
                }

                $contractPrice = $room['contractPrice'] ?? 0;
                $markupPercentage = $room['markupPercentage'] ?? 0;
                $markupValue = ($markupPercentage / 100) * $contractPrice;
                $points = ($contractPrice + $markupValue) / 1.2;
                
                $hotel['rooms'][$ctr]['masayaPoints'] = round($points);

                $ctr++;

            }

            return view('hotels::hotel', [
                'hotel' => $hotel['hotel'],
                'rooms' => $hotel['rooms'],
                'categories' => $hotel['categories'],
                'reviews' => $reviews
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function room($id, Request $request)
    {
        try {
            $id = Crypt::decryptString($id);

            // Fetch Room Details
            $room = $this->fetchFromApi('/api/public/room/details/' . $id, [
                'dates' => $request->input('dates') ?? null
            ]);

            if (!$room || empty($room['room'])) {
                throw new \Exception('Room details not found.');
            }

            // Fetch Room Reviews
            $roomTypeId = $room['room'][0]['roomTypeId'];
            $reviews = $this->fetchFromApi('/api/public/room/reviews/' . $roomTypeId);

            // Calculate Ratings (Handle cases where values may not exist)
            $cleanliness = isset($reviews['reviews'][0]['cleanliness']) ? ($reviews['reviews'][0]['cleanliness'] / 5) * 100 : 0;
            $facilities = isset($reviews['reviews'][0]['facilities']) ? ($reviews['reviews'][0]['facilities'] / 5) * 100 : 0;
            $valueForMoney = isset($reviews['reviews'][0]['valueForMoney']) ? ($reviews['reviews'][0]['valueForMoney'] / 5) * 100 : 0;
            $service = isset($reviews['reviews'][0]['service']) ? ($reviews['reviews'][0]['service'] / 5) * 100 : 0;
            $location = isset($reviews['reviews'][0]['location']) ? ($reviews['reviews'][0]['location'] / 5) * 100 : 0;
            $noOfReviews = isset($reviews['hotelUserReviews']) ? count($reviews['hotelUserReviews']) : 0;

            // Fetch Available Dates for Room
            $ratePlanId = $room['room'][0]['ratePlanId'];
            $dates = $this->fetchFromApi("/api/public/room/dates/{$roomTypeId}/{$ratePlanId}", [
                'currency' => session()->get('currency', 'PHP')
            ]);

            // Fetch Room Availability Computation
            $computation = $this->fetchFromApi('/api/hotels/room/available', [
                'startDate' => session('startDate'),
                'endDate' => session('endDate'),
                'roomTypeId' => $roomTypeId,
                'ratePlanId' => $ratePlanId,
                'currency' => session()->get('currency', 'PHP'),
                'noOfRooms' => 1,
            ]);

            // Compute Points Using Formula
            $contractPrice = optional($room['room'][0])['contractPrice'] ?? 0;
            $markupPercentage = optional($room['room'][0])['markupPercentage'] ?? 0;
            $markupValue = ($markupPercentage / 100) * $contractPrice;
            $points = ($contractPrice + $markupValue) / 1.2;

            return view('hotels::room', [
                'room' => $room['room'],
                'reviews' => $reviews,
                'cleanliness' => $cleanliness,
                'facilities' => $facilities,
                'valueForMoney' => $valueForMoney,
                'service' => $service,
                'location' => $location,
                'isAuthor' => 0,
                'noOfReviews' => $noOfReviews,
                'dates' => $dates,
                'computation' => $computation,
                'hotel' => $room['room'][0]['hotel'],
                'minPrice' => $room['minPrice'] ?? 0,
                'minMasayaPoints' => round($points)
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function customerInformation($id)
    {
        try
        {
            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }


            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::user()->id;
            $id = Crypt::decryptString($id);

            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', config('app.url'). '/api/customer/profile/' . $customerId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);

            $profile = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', config('app.url'). '/api/hotels/transaction/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);

            $transaction = json_decode($response->getBody()->getContents(),true);


            if($transaction['transaction']['transactionStatusId'] == TransactionStatus::paid()){
                return redirect()->to('/hotels/booking/details/'.Crypt::encryptString($transaction['transaction']['id']));
            }

            $response = $client->request('GET', config('app.url'). '/api/public/room/reviews/' . $transaction['roomTypeId'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);
            $reviews = json_decode($response->getBody()->getContents(),true);
            $noOfReviews = count($reviews['hotelUserReviews']);


            $payment_gateways = PaymentGateway::select('gateway','active')->get();

            return view('hotels::checkout.customer-information', [
                'profile' => $profile['profile'],
                'transaction' => $transaction['transaction'],
                'masayaPoints' => $transaction['masayaPoints'],
                'nights' => $transaction['nights'],
                'adults' => $transaction['adults'],
                'children' => $transaction['children'],
                'noOfRooms' => $transaction['noOfRooms'],
                'hotel' => $transaction['hotel'],
                'room' => $transaction['room'],
                'reviews' => $reviews,
                'noOfReviews' => $noOfReviews,
                'payment_gateways' => $payment_gateways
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
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', config('app.url') . $endpoint, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
                'query' => $query
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            return [];
        }
    }

    public function paymentInformation()
    {

    }
    public function bookingConfirmed()
    {

    }
}
