<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Session;

class TourController extends Controller
{
    public function listTour(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $desiredDate = $request->post('desiredDate') != null ? $request->post('desiredDate') : date('D M d');
            Session::put('desiredDate', $desiredDate);

            $response = $client->request('GET', env('API_URL') . '/public/active/travelPackage' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],'json' => [
                    'location' => $request->post('location'),
                    'inclusions' => $request->post('inclusions'),
                    'filter' => $request->post('filter'),
                    'touristType' => $request->post('touristType'),
                    'sortBy' => $request->post('sortBy'),
                    'desiredDate' => $desiredDate,
                    'page' => $request->post('page')
                ]
            ]);   
            $travelPackages = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/tourLocations'  ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $tourLocations = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/tourInclusion'  ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $inclusions = json_decode($response->getBody()->getContents(),true);

            $ctr = 0;
            foreach($inclusions['voucherInclusions'] as $inclusion)
            {
                $inclusions['voucherInclusions'][$ctr]['count'] = 0;
                foreach($travelPackages['inclusionCount'] as $count)
                {
                    if($count['voucherInclusionId'] == $inclusion['id'])
                    {
                        $inclusions['voucherInclusions'][$ctr]['count'] += $count['count'];
                    }
                }

                $ctr++;
            }

            // Adding this to load next page
            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $perPage = 12; // items per page
            $currentItems = $travelPackages['travelPackagePaginated']['data'];
            $paginatedItems = new LengthAwarePaginator(
                $currentItems,
                $travelPackages['travelPackageCount'],
                $perPage,
                $currentPage,
                ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => [
                    'location' => $request->post('location'),
                    'inclusions' => $request->post('inclusions'),
                    'filter' => $request->post('filter'),
                    'touristType' => $request->post('touristType'),
                    'sortBy' => $request->post('sortBy'),
                    'desiredDate' => $request->post('desiredDate')]]
            );


            return view('customer.tours.listTour', [
                'travelPackages' => $travelPackages['travelPackagePaginated']['data'],
                'gitCount' => $travelPackages['gitCount'],
                'fitCount' => $travelPackages['fitCount'],
                'accommodationCount' => $travelPackages['withAccommodation'],
                'transportationCount' => $travelPackages['withTransportation'],
                'tourLocations' => $tourLocations['tourLocations'],
                'inclusions' => $inclusions['voucherInclusions'],
                'pageType' => 'withHeader', 
                'paginatedItems' => $paginatedItems,
                'total' => $travelPackages['travelPackageCount'],
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function tourDetail($id)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', env('API_URL') . '/public/travelPackage/' . $id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $travelPackage = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/country'  ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $countries = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/voucherUserReview/active/' . $travelPackage['travelPackage']['voucherId'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $reviews = json_decode($response->getBody()->getContents(),true);
            // return $travelPackage['travelPackage']['merchant'];
            return view('customer.tours.tourDetail', [
                'travelPackage' => $travelPackage['travelPackage'],
                'countries' => $countries['countries'],
                'reviews' => $reviews['reviews'], 
                'voucherReviews' => $reviews['voucherReviews'], 
                'noOfReviews' => count($reviews['voucherReviews']),
                'service' => ($reviews['reviews'][0]['service'] / 5) * 100,
                'facility' => ($reviews['reviews'][0]['facility'] / 5) * 100,
                'valueForMoney' => ($reviews['reviews'][0]['valueForMoney'] / 5) * 100,
                'safetyMeasures' => ($reviews['reviews'][0]['safetyMeasures'] / 5) * 100,
                'average' =>  $reviews['average'], 
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

    }

    public function tourCheckout(Request $request, $tourId)
    {
        try
        {
            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($tourId);
            $response = $client->request('POST', env('API_URL') . '/travelPackage/transaction/store' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],'json' => [
                    'userId' => Auth::id(),
                    'travelPackageId' => $id,
                    'count' => $request->post('count'),
                ]
            ]);   
            $response = json_decode($response->getBody()->getContents(),true);
            if($response['message'] != 'Error' && $response['message'] != 'Validation Error'){
                return redirect('/tourCheckout/'.Crypt::encryptString($response['transactionId']));
            } else {
                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function guestInformation($transactionId)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($transactionId);
            $response = $client->request('GET', env('API_URL') . '/travelPackage/transaction/' . $id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
            $transaction = json_decode($response->getBody()->getContents(),true);
            $travelPackage = $transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'][0]['travel_package'];

            $response = $client->request('GET', env('API_URL') . '/public/voucherUserReview/active/' . $travelPackage['voucherId'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $reviews = json_decode($response->getBody()->getContents(),true);

            return view('customer.tours.checkout', [
                'transaction' => $transaction['transaction'],
                'travelPackage' => $travelPackage,
                'noOfReviews' => count($reviews['voucherReviews']),  
                'average' =>  $reviews['average'], 
                'pageType' => 'withHeader', 
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function tourConfirmBooking(Request $request, $transactionId)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($transactionId);
            $response = $client->request('POST', env('API_URL') . '/travelPackage/transaction/confirmBooking/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'firstName' => $request->post('firstName'),
                    'lastName' => $request->post('lastName'),
                    'email' => $request->post('email'),
                    'mobileNo' => $request->post('phone'),
                    'countryCode' => $request->post('countryCode'),
                    'specialRequest' => $request->post('specialRequest'),
                    'desiredDate' => $request->post('desiredDate') != null ? date('Y-m-d', strtotime($request->post('desiredDate'))) : null,
                ]
            ]);
            
            $response = json_decode($response->getBody()->getContents(),true);
            if($response['message'] != 'Validation Error')
            {
                $encryptedId = Crypt::encryptString($id);
                return redirect('/tourPayment/'.$encryptedId);
            }
            else
            {
                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function paymentMethod($transactionId)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($transactionId);
            $response = $client->request('GET', env('API_URL') . '/travelPackage/transaction/' . $id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
            $transaction = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/customer/profile/' . Auth::id(),[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $profile = json_decode($response->getBody()->getContents(),true);

            $travelPackage = $transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'][0]['travel_package'];
            $response = $client->request('GET', env('API_URL') . '/public/voucherUserReview/active/' . $travelPackage['voucherId'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $reviews = json_decode($response->getBody()->getContents(),true);
            
            $noOfVouchers = $transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'][0]['count'];
            $response = $client->request('GET', env('API_URL') . '/travelPackage/checkAvailability/'.$travelPackage['voucherId'] .'/'. $noOfVouchers ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
            $checkAvailability = json_decode($response->getBody()->getContents(),true);

            return view('customer.tours.payment', [
                'transaction' => $transaction['transaction'],
                'travelPackage' => $travelPackage,
                'pageType' => 'withHeader', 
                'memberDetails' => $profile['profile'],
                'noOfReviews' => count($reviews['voucherReviews']),  
                'average' =>  $reviews['average'],
                'checkAvailability' => $checkAvailability 
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function getTransactionItems($transactionId, $amountPaid, $paymentReferenceNo)
    {
        try{
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('GET', env('API_URL') . '/travelPackage/transaction/' . Crypt::decryptString($transactionId) ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
            $transaction = json_decode($response->getBody()->getContents(),true);
            
            $items = [];
            $item = $transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'][0];
            // foreach($transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'] as $item)
            // {
                $rooms = [
                    'amount' => ['value' => $item['travel_package']['voucher']['price'], 'description' => 'per voucher'],
                    'totalAmount' => ['value' => $amountPaid],
                    'name' => $item['travel_package']['voucher']['voucherName'],
                    'code' => "".$item['travelPackageId']."",
                    'description' => 'Purchase Tour Voucher',
                    'quantity' => "".$item['count']."",
                ];

                array_push($items, $rooms);
            // }

            $transactionDetails = [
                'successRedirectUrl' => env('APP_URL')."/voucherPayment/tours/paymaya/success/".$paymentReferenceNo."/".$transactionId,
                'failureRedirectUrl' => env('APP_URL')."/tourPayment/".$transactionId,
                'items' => $items,
                'transaction' => $transaction,
                'amountPaid' => $amountPaid,
                'paymentReferenceNo' => $paymentReferenceNo
            ];

            return $transactionDetails;

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function paymentSuccess($request)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request['transactionId']);

            $response = $client->request('POST', env('API_URL') . '/travelPackage/transaction/paymentSuccess/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'paymentMethod' => $request['paymentMethod'], // this should come from payment gateway
                    'amountPaid' => $request['amount'], // this should come from payment gateway
                    'paymentReferenceNo' => $request['paymentReferenceNo'], // this should come from payment gateway
                    'currency' => $request['currency'],
                ]
            ]);
            $response = json_decode($response->getBody()->getContents(),true);
            return redirect('/listBooking#containerTour')->with(['status' => 'You have secured a booking with us.']);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    
}
