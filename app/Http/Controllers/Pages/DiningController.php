<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DiningController extends Controller
{
    public function index() {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/dining', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $dinings = json_decode($response->getBody()->getContents(), true);

            return view('dining.index', [
                'pageType' => 'withHeader',
                'diningsActive' => $dinings['diningsActive'],
                'diningsUnactive' => $dinings['diningsUnactive'],
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create() {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/dining/merchants', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $merchants = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', env('API_URL') . '/voucherInclusion/dinings', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $voucherInclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', env('API_URL') . '/voucherExclusion/dinings', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $voucherExclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', env('API_URL') . '/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $countries = json_decode($response->getBody()->getContents(),true);

            return view('dining.create', [
                'pageType' => 'withHeader',
                'merchants' => $merchants['merchants'],
                'countries' => $countries,
                'voucherInclusions' => $voucherInclusions['voucherInclusions'],
                'voucherExclusions' => $voucherExclusions['voucherExclusions'],
                'voucherCategoryId' => $voucherInclusions['voucherCategoryId'],
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function store(Request $request) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if($request->hasFile('image')) {
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,png,jpg|max:2048',
                    'primaryImage' => 'required|string'
                ]);
                if($validator->fails()) {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }
                $images = $request->file('image');
                $imagePath = [];
                $ctr = 0;
                foreach($images as $image) {
                    $imagePath[$ctr] = Storage::disk('s3')->put('voucher_images', $image);
                    $ctr++;
                }
            }
            else {
                $response = ['errors' => array('Voucher Image is required.'), 'message' => 'Image Error'];
                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            $response = $client->request('POST', env('API_URL') . '/dining/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'voucherName' => $request->post('voucherName'),
                    'quantity' => $request->post('quantity'),
                    'city' => $request->post('city'),
                    'country' => $request->post('country'),
                    'validFrom' => $request->post('validFrom'),
                    'latitude' => $request->post('latitude'),
                    'longitude' => $request->post('longitude'),
                    'inclusions' => $request->post('inclusions'),
                    'exclusions' => $request->post('exclusions'),
                    'validUntil' => $request->post('validUntil'),
                    'noOfPax' => $request->post('noOfPax'),
                    'price' => $request->post('price'),
                    'masayaPoints' => $request->post('masayaPoints'),  
                    'merchantId' => $request->post('merchantId'),
                    'description' => $request->post('voucher-trixFields')['description'],
                    'imagePath' => $imagePath,
                    'toDelete' => $request->post('toDelete'),
                    'primaryImageIndex' => $request->post('primaryImage'),
                ],             
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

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

            $response = $client->request('GET', env('API_URL') . '/dining/merchants', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $merchants = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', env('API_URL') . '/voucherInclusion/dinings', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $voucherInclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', env('API_URL') . '/voucherExclusion/dinings', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $voucherExclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', env('API_URL') . '/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $countries = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/dining/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $dining = json_decode($response->getBody()->getContents(),true);

            return view('dining.edit', [
                'pageType' => 'withHeader',
                'merchants' => $merchants['merchants'],
                'countries' => $countries,
                'dining' => $dining['dining'],
                'voucherInclusions' => $voucherInclusions['voucherInclusions'],
                'voucherExclusions' => $voucherExclusions['voucherExclusions'],
                'voucherCategoryId' => $voucherInclusions['voucherCategoryId'],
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
            $imagePath = [];

            if($request->hasFile('image')) {
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,png,jpg|max:2048',
                ]);
                if($validator->fails()) {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }
                $images = $request->file('image');
                $imagePath = [];
                $ctr = 0;
                foreach($images as $image) {
                    $imagePath[$ctr] = Storage::disk('s3')->put('voucher_images', $image);
                    $ctr++;
                }
            }
            
            // dd($request->post(), $imagePath, $id);
            $response = $client->request('PUT', env('API_URL') . '/dining/update/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'voucherName' => $request->post('voucherName'),
                    'quantity' => $request->post('quantity'),
                    'city' => $request->post('city'),
                    'country' => $request->post('country'),
                    'validFrom' => $request->post('validFrom'),
                    'latitude' => $request->post('latitude'),
                    'longitude' => $request->post('longitude'),
                    'inclusions' => $request->post('inclusions'),
                    'exclusions' => $request->post('exclusions'),
                    'validUntil' => $request->post('validUntil'),
                    'noOfPax' => $request->post('noOfPax'),
                    'price' => $request->post('price'),
                    'masayaPoints' => $request->post('masayaPoints'),  
                    'merchantId' => $request->post('merchantId'),
                    'description' => $request->post('voucher-trixFields')['description'],
                    'imagePath' => $imagePath,
                    'toDelete' => $request->post('toDelete'),
                    'primaryImageIndex' => $request->post('primaryImage'),
                ],             
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
}
