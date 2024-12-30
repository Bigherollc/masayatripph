<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            if(Auth::user()->userRole[0]->roleId == 1)
            {
                $response = $client->request('GET', env('API_URL') . '/user/customer/all',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);      
            }
            else
            {
                $hotelId = Auth::user()->userRole[0]->hotelId;
                $response = $client->request('GET', env('API_URL') . '/user/customer/hotel/' . $hotelId,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);   
            }
                   
            $users = json_decode($response->getBody()->getContents(),true);
            return view('users.regularUser.index', [
                'pageType' => 'withHeader', 
                'users' => $users,

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

    }

    public function create(Request $request)
    {
        try {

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
            
            return view('users.regularUser.new', [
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
            $userId = Auth::user()['id'];
           
            $response = $client->request('POST', env('API_URL') . '/user/customer/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'mobileNumber' => $request->input('mobileNumber'),
                    'hotelId' => $request->input('hotel'),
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

            $response = $client->request('GET', env('API_URL') . '/user/customer/' .$request->id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $customer = json_decode($response->getBody()->getContents(),true);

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
            return view('users.regularUser.show', [
                'pageType' => 'withHeader', 
                'customer' => $customer['customer'],
                'hotels' => $hotels['hotels'],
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
           
            $response = $client->request('PUT', env('API_URL') . '/user/customer/update',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'id' => $request->input('id'),
                    'mobileNumber' => $request->input('mobileNumber'),
                    'hotelId' => $request->input('hotel'),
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

    public function deactivate(Request $request)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
           
            $response = $client->request('PUT', env('API_URL') . '/user/customer/deactivate/'. $request->id,[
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

    public function activate(Request $request)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
           
            $response = $client->request('PUT', env('API_URL') . '/user/customer/activate/'. $request->id,[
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

    public function deactivateMany(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->input('id'));
            foreach($ids as $id)
            {
                $response = $client->request('PUT', env('API_URL') . '/user/customer/deactivate/' . $id ,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);
            }
            
            $response = json_decode($response->getBody()->getContents(),true);
            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
           
            $response = $client->request('DELETE', env('API_URL') . '/user/customer/delete/'. $request->id,[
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

    public function reset(Request $request, $id)
    {
        try {
            $customer = Customer::find($id);

            $status = Password::broker('customers')->sendResetLink(['email' => $customer->email]);

            return redirect()->back()->with([
                'response' => $status, 
                'pageType' => 'withHeader', 
            ]);
 
         } catch (ClientException $e) { 
             throw new \Exception($e->getMessage()); 
         }
    }
}
