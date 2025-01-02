<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class MerchantController extends Controller
{
    public function index() {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/merchant',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $response = json_decode($response->getBody()->getContents(),true);

            return view('merchant.index', [
                'pageType' => 'withHeader',
                'merchants' => $response['merchants'],
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function create() {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/merchantType',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $response = json_decode($response->getBody()->getContents(),true);

            return view('merchant.create', [
                'pageType' => 'withHeader',
                'merchantTypes' => $response['merchantTypes'],
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('POST', env('API_URL') . '/merchant/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'merchantName' => $request->input('merchantName'),
                    'merchantTypeId' => $request->input('merchantTypeId'),
                    'contactNo' => $request->input('contactNo'),
                    'email' => $request->input('email'),
                    'termsAndConditions' => $request->input('merchant-trixFields')['termsAndConditions'],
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

    public function edit($id) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/merchantType',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $merchantTypes = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/merchant/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $merchant = json_decode($response->getBody()->getContents(),true);
            
            return view('merchant.edit', [
                'pageType' => 'withHeader',
                'merchant' => $merchant['merchant'],
                'merchantTypes' => $merchantTypes['merchantTypes'],
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', env('API_URL') . '/merchant/update/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'merchantName' => $request->input('merchantName'),
                    'merchantTypeId' => $request->input('merchantTypeId'),
                    'contactNo' => $request->input('contactNo'),
                    'email' => $request->input('email'),
                    'termsAndConditions' => $request->input('merchant-trixFields')['termsAndConditions'],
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

    public function activate($id) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/merchant/activate/'. $id, [
                'headers' => [
                    'Accept' => 'application',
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

    public function deactivate($id) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/merchant/deactivate/'. $id, [
                'headers' => [
                    'Accept' => 'application',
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
