<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;

class TravelAgencyController extends Controller
{
    public function index()
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/travelAgency',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $travelAgencies = json_decode($response->getBody()->getContents(),true);
        
            $response = $client->request('GET', env('API_URL') . '/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $countries = json_decode($response->getBody()->getContents(),true);

            return view('travelAgency.index', [
                'pageType' => 'withHeader', 
                'travelAgencies' => $travelAgencies,
                'countries' => $countries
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

            $response = $client->request('POST', env('API_URL') . '/travelAgency/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'travelAgency' => $request->post('travelAgency'),
                    'contactPerson' => $request->post('contactPerson'),
                    'contactNumber' => $request->post('contactNumber'),
                    'email' => $request->post('email'),
                    'address' => $request->post('address'),
                    'city' => $request->post('city'),
                    'country' => $request->post('country')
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

    public function show($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/travelAgency/get/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $travelAgency = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $countries = json_decode($response->getBody()->getContents(),true);

            return view('travelAgency.edit', [
                'pageType' => 'withHeader', 
                'travelAgency' => $travelAgency['travelAgency'],
                'countries' => $countries,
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

            $status = $request->post('status') == 'on' ? 1 : 0;
            $response = $client->request('PUT', env('API_URL') . '/travelAgency/update/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'travelAgency' => $request->post('travelAgency'),
                    'contactPerson' => $request->post('contactPerson'),
                    'contactNumber' => $request->post('contactNumber'),
                    'email' => $request->post('email'),
                    'address' => $request->post('address'),
                    'city' => $request->post('city'),
                    'country' => $request->post('country'),
                    'status' => $status,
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

    public function delete($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('DELETE', env('API_URL') . '/travelAgency/delete/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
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
