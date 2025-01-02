<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\VoucherClaimStatus;
use Illuminate\Support\Facades\Crypt;

class ProfileController extends Controller
{
    
    public function index()
    {
        try
        {
            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Auth::user()->id;

            $response = $client->request('GET', env('API_URL') . '/customer/profile/' .$id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
                   
            $profile = json_decode($response->getBody()->getContents(),true);

            // $response = $client->request('GET', env('API_URL') . '/favorites/' .$id ,[
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ]
            // ]);   
                   
            // $favorites = json_decode($response->getBody()->getContents(),true);

            // $response = $client->request('GET', env('API_URL') . '/vouchersales/' .$id ,[
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ]
            // ]);   
                   
            // $voucherSales = json_decode($response->getBody()->getContents(),true);
            // $claimedStatusId = VoucherClaimStatus::getClaimedStatusId();
            return view('customer.profile.index', [
                'profile' => $profile['profile']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function update(Request $request, $id)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', env('API_URL') . '/customer/profile/update/' .$id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'city' => $request->input('city'),
                    'country' => $request->input('country'),
                    'mobileNumber' => $request->input('mobileNumber'),
                    'birthday' => $request->input('birthday'),
                    'email' => $request->input('email'),
                    'passport' => $request->input('passport'),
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

    public function changePassword(Request $request, $id)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', env('API_URL') . '/customer/change/password/' .$id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'oldPassword' => $request->input('oldPassword'),
                    'password' => $request->input('newPassword'),
                    'password_confirmation' => $request->input('confirmPassword'),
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
