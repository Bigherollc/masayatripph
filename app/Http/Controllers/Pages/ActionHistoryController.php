<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class ActionHistoryController extends Controller
{
    public function index() 
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/actionHistory/all',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $actionHistories = json_decode($response->getBody()->getContents(),true);     

            // dd($actionHistories);
            
            return view('actionHistory.index', [
                'pageType' => 'withHeader', 
                'actionHistories' => $actionHistories,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }

    }

    public function roomActionHistory(Request $request)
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
            $search = $request->post('search') == 'on' ? 1 : 0;
            $userId = $request->post('user') == 'all' || empty($request->post('user'))? 0 : Crypt::decryptString($request->post('user'));
            $hotelId = $request->post('hotel') == 'all' || empty($request->post('hotel')) ? 0 : Crypt::decryptString($request->post('hotel'));

            $response = $client->request('GET', env('API_URL') . '/actionHistory/room',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'userId' => $userId,
                    'hotelId' => $hotelId,
                    'search' => $search
                ]
            ]);        
            $actionHistories = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/user/admin',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $users = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $hotels = json_decode($response->getBody()->getContents(),true);
            
            return view('actionHistory.room', [
                'pageType' => 'withHeader', 
                'actionHistories' => $actionHistories,
                'users' => $users,
                'hotels' => $hotels,
                'dateRange' => $dateRange
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function transactionActionHistory(Request $request)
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
            $search = $request->post('search') == 'on' ? 1 : 0;
            $userId = $request->post('user') == 'all' || empty($request->post('user'))? 0 : Crypt::decryptString($request->post('user'));

            $response = $client->request('GET', env('API_URL') . '/actionHistory/transaction',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'userId' => $userId,
                    'search' => $search
                ]
            ]);        
            $actionHistories = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/user',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $users = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $hotels = json_decode($response->getBody()->getContents(),true);
            
            return view('actionHistory.transaction', [
                'pageType' => 'withHeader', 
                'actionHistories' => $actionHistories,
                'users' => $users,
                'hotels' => $hotels,
                'dateRange' => $dateRange
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }
}
