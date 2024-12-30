<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\UserRole;
use App\Models\Hotel;
use App\Models\User;

class HotelAttendeeController extends Controller
{
    public function index()
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            if(Auth::user()->userRole[0]->roleId == 1)
            {
                $response = $client->request('GET', env('API_URL') . '/user/hotelattendee/all',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);
            }
            else
            {
                $hotelId = Auth::user()->userRole[0]->hotelId;
                $response = $client->request('GET', env('API_URL') . '/user/hotelattendee/hotel/' . $hotelId,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);
            }       
            $users = json_decode($response->getBody()->getContents(),true);
            return view('users.hotelAttendee.index', [
                'pageType' => 'withHeader', 
                'users' => $users['users'],

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

    }

    public function create() 
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $hotelName = "";
            if(Auth::user()->userRole[0]->roleId != 1)
            {
                $hotelId = Auth::user()->userRole[0]->hotelId;
                $response = $client->request('GET', env('API_URL') . '/hotel/name/' .$hotelId,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);
                $hotelName = json_decode($response->getBody()->getContents(),true);
                $hotelName = $hotelName['hotelName'];
            }
            
            $response = $client->request('GET', env('API_URL') . '/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $hotels = json_decode($response->getBody()->getContents(),true);
                
            return view('users.hotelAttendee.create', [
                'pageType' => 'withHeader', 
                'hotels' => $hotels['hotels'],
                'hotelName' => $hotelName

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function store(Request $request)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('POST', env('API_URL') . '/user/hotelattendee/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNumber' => $request->input('mobileNumber'),
                    'hotel' => $request->input('hotel'),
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

    public function show(Request $request) 
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelName = "";
            if(Auth::user()->userRole[0]->roleId != 1)
            {
                $hotelId = Auth::user()->userRole[0]->hotelId;
                $response = $client->request('GET', env('API_URL') . '/hotel/name/' .$hotelId,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);
                $hotelName = json_decode($response->getBody()->getContents(),true);
                $hotelName = $hotelName['hotelName'];
            }
            
            $response = $client->request('GET', env('API_URL') . '/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $hotels = json_decode($response->getBody()->getContents(),true);

            $user = $client->request('GET', env('API_URL') . '/user/' . $request->id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $user = json_decode($user->getBody()->getContents(),true);
            return view('users.hotelAttendee.edit', [
                'pageType' => 'withHeader', 
                'hotels' => $hotels['hotels'],
                'user' => $user,
                'hotelName' => $hotelName

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

    }

    public function update(Request $request)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('PUT', env('API_URL') . '/user/hotelattendee/update',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'id' => $request->input('id'),
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNumber' => $request->input('mobileNumber'),
                    'hotel' => $request->input('hotel'),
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
}
