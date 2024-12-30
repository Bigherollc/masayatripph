<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class FacilityController extends Controller
{
    public function index() 
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/facilityCategory',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $categories = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/facility',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $facilities = json_decode($response->getBody()->getContents(),true);

            return view('settings.facility.index', [
                'pageType' => 'withHeader', 
                'facilities' => $facilities['facilities'],
                'categories' => $categories['categories'],

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }

    }

    public function create()
    {
        $client = new \GuzzleHttp\Client();
        $token = Auth::user()->createToken('auth_token')->plainTextToken;
        $response = $client->request('GET', env('API_URL') . '/facilityCategory',[
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $token,
            ]
        ]);        
        $categories = json_decode($response->getBody()->getContents(),true);
        return view('settings.facility.create', [
            'pageType' => 'withHeader', 
            'categories' => $categories['categories'],
        ]);

    }

    public function store(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('POST', env('API_URL') . '/facility/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'categoryId' => $request->input('categoryId'),
                    'facility' => $request->input('facility'),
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
            $response = $client->request('GET', env('API_URL') . '/facility/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $facility = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/facilityCategory',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $categories = json_decode($response->getBody()->getContents(),true);

            return view('settings.facility.edit', [
                'pageType' => 'withHeader', 
                'facility' => $facility['facility'],
                'categories' => $categories['categories'],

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
            $response = $client->request('PUT', env('API_URL') . '/facility/update/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'categoryId' => $request->input('categoryId'),
                    'facility' => $request->input('facility'),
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

    public function delete(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('DELETE', env('API_URL') . '/facility/delete/'.$id,[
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
