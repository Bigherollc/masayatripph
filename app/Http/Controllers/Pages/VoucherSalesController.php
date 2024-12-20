<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use App\Models\VoucherClaimStatus;

class VoucherSalesController extends Controller
{
    public function index()
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotels = json_decode($response->getBody()->getContents(),true);

            return view('voucherSales.index', [
                'pageType' => 'withHeader', 
                'hotels' => $hotels,

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function show($id, Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($request->id);

            $response = $client->request('GET', env('API_URL') . '/hotel/' . $hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/vouchercategory/hotel/' . $hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $categories = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/hotel/' . $hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            if(Auth::user()->isHotelAttendee())
            {
                $response = $client->request('GET', env('API_URL') . '/vouchersales/hotelattendee/' . $hotelId,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
            }
            else
            {
                $response = $client->request('GET', env('API_URL') . '/vouchersales/hotel/' . $hotelId,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
            }
            $voucherSales = json_decode($response->getBody()->getContents(),true);
            $claimedStatusId = VoucherClaimStatus::getClaimedStatusId();

            return view('voucherSales.list', [
                'pageType' => 'withHeader', 
                'categories' => $categories['categories'],
                'hotel' => $hotel['hotel'],
                'voucherSales' => $voucherSales['voucherSales'],
                'claimedStatusId' => $claimedStatusId
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function claim(Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);
            $response = $client->request('PUT', env('API_URL') . '/vouchersales/claim/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'userId' => Auth::id(),
                    'claimedDate' => date('Y-m-d')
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
