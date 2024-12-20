<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Services\MasayaServices;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TransactionController extends Controller
{
    public function index(Request $request, $type)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if(empty($request->post("dates")))
            {
                $startDate = date("m/d/Y", strtotime("monday this week"));
                $endDate = date("m/d/Y", strtotime("sunday this week"));
            }
            else
            {
                $filter = explode(" - ", $request->post("dates"));
                $startDate = $filter[0];
                $endDate = $filter[1];
            }
            
            $dateRange = $startDate." - ".$endDate;

            $response = $client->request('GET', env('API_URL') . '/transaction',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'type' => $type,
                    'filterBy' => $request->post('filterBy'),
                    'startDate' => $startDate,
                    'endDate' => $endDate
                ],
            ]);           
            
            $transactions = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/user/list/3',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $users = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $hotels = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/travelPackage',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $travelPackages = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transactionStatus',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transactionStatuses = json_decode($response->getBody()->getContents(),true);
            
            return view('transaction.'.$type.'.index', [
                'pageType' => 'withHeader', 
                'transactions' => $transactions,
                'users'=> $users,
                'hotels'=> $hotels,
                'travelPackages'=> $travelPackages,
                'dateRange' => $dateRange,
                'transactionStatuses' => $transactionStatuses
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create($type)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/user/list/3',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $users = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $hotels = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transactionStatus',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transactionStatuses = json_decode($response->getBody()->getContents(),true);

            $currencies = [
                'PHP', // Philippine Peso
                'USD', // US Dollar
                'CNY', // Chinese Yuan (RMB)
                'JPY', // Japanese Yen
                'IDR', // Indonesian Rupiah
                'KRW', // South Korean Won
            ];

            return view('transaction.'.$type.'.create', [
                'pageType' => 'withHeader', 
                'users'=> $users,
                'hotels'=> $hotels,
                'transactionStatuses' => $transactionStatuses,
                'cancelled' => TransactionStatus::cancelled(),
                'cancelledByMasaya' => TransactionStatus::cancelledByMasaya(),
                'likes' => TransactionStatus::liked(),
                'cart' => TransactionStatus::cart(),
                'unpaid' => TransactionStatus::unpaid(),
                'paid' => TransactionStatus::paid(),
                'used' => TransactionStatus::used(),
                'earn' => TransactionStatus::earn(),
                'currencies' => $currencies,

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
    public function store(Request $request, $type)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            // $response = $client->request('GET', env('API_URL') . '/transaction/number', [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ],
            // ]);

            // $transactionNo = $response->getBody()->getContents();
            if(strpos($request->post('dates'), '-'))
            {
                $date = explode(' - ', $request->post('dates'));
            }
            else
            {
                $date[0] = $request->post('dates');
                $date[1] = date('Y-m-d', strtotime('+1 day '.$request->post('dates')));
            }

            $response = $client->request('POST', env('API_URL') . '/transaction/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'userId' => $request->post('userId'),
                    'date' => $request->post('dates'),
                    'rooms' => $request->post('rooms'),
                    'count' => $request->post('quantity'),
                    'totalPrice' => $request->post('originalTotalPrice'),
                    'subtotal' => $request->post('originalSubtotal'),
                    'checkIn' => date('Y-m-d', strtotime($date[0])),
                    'checkOut' => date('Y-m-d', strtotime($date[1])),
                    'paymentReferenceNo' => $request->post('paymentReferenceNo'),
                    'transactionStatusId' => $request->post('transactionStatusId'),
                    'orderDate' => $request->post('orderDate'),
                    'type' => $type,
                    'travelPackageId'=> $request->post('travelPackageId'),
                    'firstName' => $request->post('firstName'),
                    'lastName' => $request->post('lastName'),
                    'email' => $request->post('email'),
                    'mobileNo' =>  $request->post('mobileNo'),
                    'cancelledDate' => $request->post('cancelledDate'),
                    'reasonForCancellation' => $request->post('reasonForCancellation'),
                    'specialRequest' =>  $request->post('specialRequest'),
                    'currency' =>  $request->post('currency'),
                    'paymentMethod' =>  $request->post('paymentMethod'),
                    'amountPaid' => $request->post('amountPaid'),
                    'accumulatedMasayaPoints' => $request->post('accumulatedMasayaPoints'),
                    'isEmailEnabled' => $request->post('isEmailEnabled') == 'on' ? 1 : 0
                ]
            ]);
            $response = json_decode($response->getBody()->getContents(),true);
            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
    public function show($type, $id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('GET', env('API_URL') . '/transaction/get/'. $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'type' => $type
                ]
            ]);           
            $transaction = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/user/list/3',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $users = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $hotels = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/travelPackage',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $travelPackages = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transactionStatus',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transactionStatuses = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/customer/profile/' .$transaction['transaction']['userId'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
                   
            $profile = json_decode($response->getBody()->getContents(),true);

            $currencies = [
                'PHP', // Philippine Peso
                'USD', // US Dollar
                'CNY', // Chinese Yuan (RMB)
                'JPY', // Japanese Yen
                'IDR', // Indonesian Rupiah
                'KRW', // South Korean Won
            ];

            return view('transaction.'.$type.'.edit', [
                'pageType' => 'withHeader', 
                'transaction' => $transaction['transaction'],
                'minimum' => $transaction['minimum'],
                'masayaPoints' => $transaction['masayaPoints'],
                'users'=> $users,
                'hotels'=> $hotels,
                'travelPackages'=> $travelPackages,
                'transactionStatuses' => $transactionStatuses,
                'cancelled' => TransactionStatus::cancelled(),
                'cancelledByMasaya' => TransactionStatus::cancelledByMasaya(),
                'likes' => TransactionStatus::liked(),
                'cart' => TransactionStatus::cart(),
                'unpaid' => TransactionStatus::unpaid(),
                'paid' => TransactionStatus::paid(),
                'used' => TransactionStatus::used(),
                'earn' => TransactionStatus::earn(),
                'currencies' => $currencies,
                'userPoints' => !empty($profile['profile']['masaya_points']) ? $profile['profile']['masaya_points'][0]['masayaPoints'] : 0

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function computeMasayaPoints(Request $request, MasayaServices $masayaServices)
    {
        try {
            if($request->post('paymentMethod') != 'Masaya Points'){
                $currency = $request->post('currency') == 'EP' ? 'PHP' : $request->post('currency');
                
                $masayaPoints = $masayaServices->convertToUsd($currency, $request->post('amountPaid'));
                return $masayaPoints;
            }
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
        
    }

    public function update(Request $request, $type, $id)
    {
        try {
            // return $request->all();
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('PUT', env('API_URL') . '/transaction/update/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'transactionNumber' => $request->post('transactionNumber'),
                    'userId' => $request->post('userId'),
                    'paymentReferenceNo' => $request->post('paymentReferenceNo'),
                    'transactionStatusId' => $request->post('transactionStatusId'),
                    'orderDate' => $request->post('orderDate'),
                    'roomId' => $request->post('roomId'),
                    'count'=> $request->post('quantity'),
                    'type' => $type,
                    'travelPackageId'=> $request->post('travelPackageId'),
                    'firstName' => $request->post('firstName'),
                    'lastName' => $request->post('lastName'),
                    'email' => $request->post('email'),
                    'mobileNo' =>  $request->post('mobileNo'),
                    'cancelledDate' => $request->post('cancelledDate'),
                    'reasonForCancellation' => $request->post('reasonForCancellation'),
                    'specialRequest' =>  $request->post('specialRequest'),
                    'currency' =>  $request->post('currency') == null ? $request->post('currencyValue') : $request->post('currency'),
                    'paymentMethod' =>  $request->post('paymentMethod') == null ? $request->post('paymentMethodValue') : $request->post('paymentMethod'),
                    'amountPaid' => $request->post('amountPaid'),
                    'accumulatedMasayaPoints' => $request->post('accumulatedMasayaPoints'),
                    'isEmailEnabled' => $request->post('isEmailEnabled') == 'on' ? 1 : 0
                ]
            ]);
            $response = json_decode($response->getBody()->getContents(),true);
            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
    public function delete($type, $id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('DELETE', env('API_URL') . '/transaction/delete/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);           
            $response = json_decode($response->getBody()->getContents(),true);

            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function cancel(Request $request, $type, $id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('PUT', env('API_URL') . '/transaction/cancel/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'reasonForCancellation' => $request->post('reasonForCancellation'),
                ]
            ]);           
            $response = json_decode($response->getBody()->getContents(),true);

            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function getHotelRooms($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $year = date('Y');
            
            $response = $client->request('GET', env('API_URL') . '/transaction/getHotelRooms/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'startDate' => date('Y-m-d'),
                    'endDate'=> $year.'-12-31'
                ]
            ]);           
            $rooms = json_decode($response->getBody()->getContents(),true);
            return $rooms['rooms'];

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function getRoomDates(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', env('API_URL') . '/public/room/dates/' . $request->post('roomTypeId').'/'.$request->post('ratePlanId') ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ], 'json' => [
                    'currency' => $request->post('currency')
                ]
            ]);   
            $dates = json_decode($response->getBody()->getContents(),true);
            return $dates;
        }  catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function getUserPoints($id){
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('GET', env('API_URL') . '/customer/profile/' .$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
                   
            $profile = json_decode($response->getBody()->getContents(),true);
            return !empty($profile['profile']['masaya_points']) ? $profile['profile']['masaya_points'][0]['masayaPoints'] : 0;

        }  catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function getHotelBookings($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            
            $response = $client->request('GET', env('API_URL') . '/transaction/getHotelBookingsForToday/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);           
            $bookings = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transaction/getFutureHotelBookings/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);           
            $futureBookings = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transaction/getPastHotelBookings/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);           
            $pastBookings = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/hotel/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            return view('bookings.index', [
                'pageType' => 'withHeader', 
                'bookings' => $bookings['bookings'],
                'dates' => $bookings['dates'], 
                'hotelSubCategory' => true,
                'hotel' => $hotel['hotel'],
                'futureBookings' => $futureBookings['bookings'],
                'futureDates' => $futureBookings['dates'], 
                'pastBookings' => $pastBookings['bookings'],
                'pastDates' => $pastBookings['dates'], 
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function updateBooking($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            
            $response = $client->request('POST', env('API_URL') . '/transaction/updateBooking/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);           
            $response = json_decode($response->getBody()->getContents(),true);

            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function convertPrice(Request $request)
    {
        try {
            $masayaServices = new MasayaServices();
            Session::put('currency', $request->post('currency'));
            return $masayaServices->convertValue($request->post('amount'));
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
    
}
