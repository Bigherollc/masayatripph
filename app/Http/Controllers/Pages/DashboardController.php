<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    // public function index()
    // {
    //     try {
    //         $eventCount = 123;            
    //         $userCount = 456;

    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;
            
    //         $response = $client->request('GET', env('API_URL') . '/hotel/overview',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ]
    //         ]);              
    //         $hotelOverview = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/customer/overview',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ]
    //         ]);              
    //         $customerOverview = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/voucher/overview',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ]
    //         ]);              
    //         $voucherOverview = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/vouchersales/overview',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ]
    //         ]);              
    //         $voucherSalesOverview = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/vouchersales',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //         ]);           
    //         $voucherSales = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/room/overview',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //         ]);           
    //         $rooms = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/travelPackage/overview',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //         ]);           
    //         $travelPackages = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/transaction/overview',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //         ]);           
    //         $transactions = json_decode($response->getBody()->getContents(),true);
    //         // return $transactions;
    //         return view('dashboard', [
    //             'pageType' => 'withHeader', 
    //             'eventCount' => $eventCount,
    //             'userCount' => $userCount,
    //             'hotelOverview' => $hotelOverview,
    //             'customerOverview' => $customerOverview,
    //             'voucherOverview' => $voucherOverview,
    //             'voucherSalesOverview' => $voucherSalesOverview,
    //             'voucherSales' => $voucherSales,
    //             'roomOverview' => $rooms,
    //             'travelPackageOverview' => $travelPackages,
    //             'transactionOverview' => $transactions
    //         ]);

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }

    // public function hotel($id)
    // {
    //     try {
    //         $id = Crypt::decryptString($id);
    //         $eventCount = 123;            
    //         $userCount = 456;

    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;
            
    //         $response = $client->request('GET', env('API_URL') . '/hotel/overview',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ]
    //         ]);              
    //         $hotelOverview = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/customer/overview',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ]
    //         ]);              
    //         $customerOverview = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/voucher/overview/'.$id,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ]
    //         ]);              
    //         $voucherOverview = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/vouchersales/overview',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ]
    //         ]);              
    //         $voucherSalesOverview = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/vouchersales',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //         ]);           
    //         $voucherSales = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/room/overview/'.$id,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //         ]);           
    //         $rooms = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/travelPackage/overview',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //         ]);           
    //         $travelPackages = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('GET', env('API_URL') . '/transaction/overview/'.$id,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //         ]);           
    //         $transactions = json_decode($response->getBody()->getContents(),true);
    //         // return $transactions;
    //         return view('hotelDashboard', [
    //             'pageType' => 'withHeader', 
    //             'eventCount' => $eventCount,
    //             'userCount' => $userCount,
    //             'hotelOverview' => $hotelOverview,
    //             'customerOverview' => $customerOverview,
    //             'voucherOverview' => $voucherOverview,
    //             'voucherSalesOverview' => $voucherSalesOverview,
    //             'voucherSales' => $voucherSales,
    //             'roomOverview' => $rooms,
    //             'travelPackageOverview' => $travelPackages,
    //             'transactionOverview' => $transactions
    //         ]);

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }

    public function hotelDashboard(Request $request)
    {
        try {
            if(Auth::check() && Auth::user()->isCustomer())
            {
                return view('error.accessDenied', [
                    'pageType' => 'withHeader', 
                ]);
            }
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if(empty($request->post("dates")))
            {
                $startDate = date("m/d/Y", strtotime("-7 days today"));
                $endDate = date("m/d/Y", strtotime("-1 day today"));
            }
            else
            {
                $filter = explode(" - ", $request->post("dates"));
                $startDate = $filter[0];
                $endDate = $filter[1];
            }

            $response = $client->request('GET', env('API_URL') . '/dashboard/hotels',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'startDate' => date('Y-m-d', strtotime($startDate)),
                    'endDate' => date('Y-m-d', strtotime($endDate)),
                ]
            ]);        
            $response = json_decode($response->getBody()->getContents(),true);

            // return $response;

            return view('dashboard.hotel', [
                'response' => $response,
                'dateRange' => $startDate." - ".$endDate,
                'pageType' => 'withHeader', 
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function hotelDashboardById(Request $request, $id)
    {
        try {
            $hotelId = Crypt::decryptString($id);
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if(empty($request->post("dates")))
            {
                $startDate = date("m/d/Y", strtotime("-7 days today"));
                $endDate = date("m/d/Y", strtotime("-1 day today"));
            }
            else
            {
                $filter = explode(" - ", $request->post("dates"));
                $startDate = $filter[0];
                $endDate = $filter[1];
            }

            $response = $client->request('GET', env('API_URL') . '/dashboard/hotels/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'startDate' => date('Y-m-d', strtotime($startDate)),
                    'endDate' => date('Y-m-d', strtotime($endDate)),
                ]
            ]);        
            $response = json_decode($response->getBody()->getContents(),true);
            // return $response;
            return view('dashboard.hotelAdmin', [
                'response' => $response,
                'pageType' => 'withHeader', 
                'dateRange' => $startDate." - ".$endDate,
                'id' => $id
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function tourDashboard(Request $request)
    {
        try {
            if(Auth::check() && Auth::user()->isCustomer())
            {
                return view('error.accessDenied', [
                    'pageType' => 'withHeader', 
                ]);
            }
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if(empty($request->post("dates")))
            {
                $startDate = date("m/d/Y", strtotime("-7 days today"));
                $endDate = date("m/d/Y", strtotime("-1 day today"));
            }
            else
            {
                $filter = explode(" - ", $request->post("dates"));
                $startDate = $filter[0];
                $endDate = $filter[1];
            }

            $response = $client->request('GET', env('API_URL') . '/dashboard/tours',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'startDate' => date('Y-m-d', strtotime($startDate)),
                    'endDate' => date('Y-m-d', strtotime($endDate)),
                ]
            ]);        
            $response = json_decode($response->getBody()->getContents(),true);
            // return $response['topCities'];
            return view('dashboard.tours', [
                'response' => $response,
                'dateRange' => $startDate." - ".$endDate,
                'pageType' => 'withHeader', 
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

}
