<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class RoomDiscountRateController extends Controller
{
    public function index($id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $hotelId = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/room/discount/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $discountRates = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/hotel/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            return view('roomDiscountRate.index', [
                'pageType' => 'withHeader', 
                'discountRates' => $discountRates,
                'hotel' => $hotel['hotel'],
                'hotelSubCategory' => true
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

    }

    public function create($id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $hotelId = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/hotel/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            return view('roomDiscountRate.create', [
                'pageType' => 'withHeader', 
                'id' => $hotelId,
                'hotel' => $hotel['hotel'],
                'hotelSubCategory' => true
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

    }

    public function store(Request $request, $id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('POST', env('API_URL') . '/room/discount/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'hotelId' => $id,
                    'discountName' => $request->input('name'),
                    'description' => $request->input('description'),
                    'rate' => $request->input('rate'),
                    'validFrom' => $request->input('validFrom'),
                    'validUntil' => $request->input('validUntil'),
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

    public function show(Request $request, $id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/room/discount/view/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);           
            $discountRate = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/hotel/'.$discountRate['discountRate']['hotelId'],[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            
            return view('roomDiscountRate.edit', [
                'pageType' => 'withHeader', 
                'discountRate' => $discountRate['discountRate'],
                'hotel' => $hotel['hotel'],
                'hotelSubCategory' => true
            ]);
            
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function update(Request $request, $id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $status = $request->input('status') == 'on' ? 1 : 0;

            $response = $client->request('PUT', env('API_URL') . '/room/discount/update/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'hotelId' => $id,
                    'discountName' => $request->input('name'),
                    'description' => $request->input('description'),
                    'rate' => $request->input('rate'),
                    'validFrom' => $request->input('validFrom'),
                    'validUntil' => $request->input('validUntil'),
                    'status' => $status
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

    public function destroy($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('DELETE', env('API_URL') . '/room/discount/delete/'.$id,[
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
    
    public function activate($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', env('API_URL') . '/room/discount/activate/'.$id,[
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

    public function deactivate($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', env('API_URL') . '/room/discount/deactivate/'.$id,[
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
}
