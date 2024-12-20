<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TransportationController extends Controller
{
    public function index()
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/transportation',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transportations = json_decode($response->getBody()->getContents(),true);
        
            $response = $client->request('GET', env('API_URL') . '/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $countries = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transportation/obsolete',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $obsoleteTransportations = json_decode($response->getBody()->getContents(),true);

            return view('transportation.index', [
                'pageType' => 'withHeader', 
                'transportations' => $transportations['transportations'],
                'countries' => $countries,
                'obsoleteTransportations' => $obsoleteTransportations['transportations']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create()
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
        
            $response = $client->request('GET', env('API_URL') . '/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $countries = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transportation/category/active',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $categories = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transportation/merchant',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $merchants = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/voucherInclusion/transportation',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucherInclusions = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/voucherExclusion/transportation',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucherExclusions = json_decode($response->getBody()->getContents(),true);

            return view('transportation.create', [
                'pageType' => 'withHeader', 
                'countries' => $countries,
                'categories' => $categories['categories'],
                'merchants' => $merchants['merchants'], 
                'voucherInclusions' => $voucherInclusions['voucherInclusions'],
                'voucherExclusions' => $voucherExclusions['voucherExclusions'],
                'voucherCategoryId' => $voucherInclusions['voucherCategoryId']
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

            $response = $client->request('GET', env('API_URL') . '/transportation/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transportation = json_decode($response->getBody()->getContents(),true);
        
            $response = $client->request('GET', env('API_URL') . '/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $countries = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transportation/merchant',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $merchants = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transportation/category/active',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $categories = json_decode($response->getBody()->getContents(),true);
            $response = $client->request('GET', env('API_URL') . '/voucherInclusion/transportation',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucherInclusions = json_decode($response->getBody()->getContents(),true);
            for($x=0; $x<count($voucherInclusions['voucherInclusions']); $x++){
                $voucherInclusions['voucherInclusions'][$x]['isSelected'] = 0;
                foreach($transportation['transportation']['voucher']['package_inclusion'] as $inclusion){
                    if($inclusion['voucherInclusionId'] == $voucherInclusions['voucherInclusions'][$x]['id']){
                        $voucherInclusions['voucherInclusions'][$x]['isSelected'] = 1;
                    }
                }
            }
            $response = $client->request('GET', env('API_URL') . '/voucherExclusion/transportation',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucherExclusions = json_decode($response->getBody()->getContents(),true);

            for($x=0; $x<count($voucherExclusions['voucherExclusions']); $x++){
                $voucherExclusions['voucherExclusions'][$x]['isSelected'] = 0;
                foreach($transportation['transportation']['voucher']['package_exclusion'] as $exclusion){
                    if($exclusion['voucherExclusionId'] == $voucherExclusions['voucherExclusions'][$x]['id']){
                        $voucherExclusions['voucherExclusions'][$x]['isSelected'] = 1;
                    }
                }
            }

            return view('transportation.edit', [
                'pageType' => 'withHeader', 
                'transportation' => $transportation['transportation'],
                'countries' => $countries,
                'categories' => $categories['categories'],
                'merchants' => $merchants['merchants'],
                'voucherInclusions' => $voucherInclusions['voucherInclusions'],
                'voucherExclusions' => $voucherExclusions['voucherExclusions'],
                'voucherCategoryId' => $voucherInclusions['voucherCategoryId']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function store(Request $request)
    {
        // return $request->all();
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            if($request->hasFile('image'))
            {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => $validator->messages(), 'message' => 'Error'];
                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }
                $images = $request->file('image');
                $imagePath = [];
                $ctr = 0;
                foreach($images as $image)
                {
                    $imagePath[$ctr] = Storage::disk('s3')->put('voucher_images', $image); 
                    $ctr++;
                }
            }
            else
            {
                $response = ['errors' => ['image' => ['Voucher Image is required']], 'message' => 'Error'];
                return redirect()->back()->withInput()->with([
                    'response' => $response, 
                    'pageType' => 'withHeader',
                ]);
            }

            $response = $client->request('POST', env('API_URL') . '/transportation',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'voucherName' => $request->post('voucherName'),
                    'categoryId' => $request->post('categoryId'),
                    'quantity' => $request->post('quantity'),
                    'city' => $request->post('city'),
                    'country' => $request->post('country'),
                    'validFrom' => $request->post('validFrom'),
                    'validUntil' => $request->post('validUntil'),
                    'noOfPax' => $request->post('noOfPax'),
                    'price' => $request->post('price'), 
                    'transportationCategoryId' => $request->post('transportationCategoryId'),
                    'voucherId' => $request->post('voucherId'),
                    'merchantId' => $request->post('merchantId'),
                    'startingPoint' => $request->post('startingPoint'),
                    'endPoint' => $request->post('endPoint'),
                    'carModel' => $request->post('carModel'),
                    'plateNo' => $request->post('plateNo'),
                    'carType' => $request->post('carType'),
                    'capacity' => $request->post('noOfPax'),
                    'imagePath' => $imagePath,
                    'masayaPoints' => $request->post('masayaPoints'),
                    'description' => $request->post('voucher-trixFields')['description'],
                    'inclusions' => $request->post('inclusions'),
                    'exclusions' => $request->post('exclusions'),
                    'primaryImageIndex' => $request->post('primaryImage'),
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

    public function update(Request $request, $id)
    {
        try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $imagePath = [];
            if($request->hasFile('image'))
            {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => $validator->messages(), 'message' => 'Error'];
                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }
                $images = $request->file('image');
                $ctr = 0;
                foreach($images as $image)
                {
                    $imagePath[$ctr] = Storage::disk('s3')->put('voucher_images', $image);
                    $ctr++;
                }
            }
            $response = $client->request('PUT', env('API_URL') . '/transportation/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'voucherName' => $request->post('voucherName'),
                    'categoryId' => $request->post('categoryId'),
                    'quantity' => $request->post('quantity'),
                    'city' => $request->post('city'),
                    'country' => $request->post('country'),
                    'validFrom' => $request->post('validFrom'),
                    'validUntil' => $request->post('validUntil'),
                    'noOfPax' => $request->post('noOfPax'),
                    'price' => $request->post('price'), 
                    'transportationCategoryId' => $request->post('transportationCategoryId'),
                    'voucherId' => $request->post('voucherId'),
                    'merchantId' => $request->post('merchantId'),
                    'startingPoint' => $request->post('startingPoint'),
                    'endPoint' => $request->post('endPoint'),
                    'carModel' => $request->post('carModel'),
                    'plateNo' => $request->post('plateNo'),
                    'carType' => $request->post('carType'),
                    'capacity' => $request->post('noOfPax'),
                    'toDelete' => $request->post('toDelete'),
                    'imagePath' => $imagePath,
                    'masayaPoints' => $request->post('masayaPoints'),
                    'description' => $request->post('voucher-trixFields')['description'],
                    'inclusions' => $request->post('inclusions'),
                    'exclusions' => $request->post('exclusions'),
                    'primaryImageIndex' => $request->post('primaryImage'),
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

    public function activateDeactivateVoucher($id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('PUT', env('API_URL') . '/voucher/activateDeactivateVoucher/' . $id,[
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
