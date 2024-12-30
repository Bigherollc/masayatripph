<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;
use App\Models\Hotel;
use Illuminate\Support\Facades\Crypt;

class FavoritesController extends Controller
{

    public function store(Request $request)
    {
        try
        {
            $hotel = Hotel::where('subdomain', $request->hotel)->first(); 
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::guard('customer')->id();
            $response = $client->request('POST', env('API_URL') . '/favorites/store' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],'json' => [
                    'hotelId' => $hotel->id,
                    'customerId' => $customerId,
                    'voucherId' => Crypt::decryptString($request->input('voucherId')),
                ]
            ]);   
                   
            $favorite = json_decode($response->getBody()->getContents(),true);
            // return $favorite;
            return redirect('/profile#pills-favorite');

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function deleteFromCart(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::guard('customer')->id();
            $favorite = Favorite::where("hotelId", $request->input('hotelId'))->where("voucherId", $request->input('voucherId'))->where("customerId", $customerId)->first();
            $response = $client->request('DELETE', env('API_URL') . '/favorites/delete/' . $favorite->id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
                   
            $favorite = json_decode($response->getBody()->getContents(),true);
            return $favorite;

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function delete(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('DELETE', env('API_URL') . '/favorites/delete/' . $request->id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
                   
            $favorite = json_decode($response->getBody()->getContents(),true);
            return $favorite;

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
}
