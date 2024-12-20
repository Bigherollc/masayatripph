<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TravelPackageController extends Controller
{
    public function index($category = null, $subCategory = null, $touristType = null)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('GET', env('API_URL') . '/travelPackage',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'tourCategory' => $category,
                    'tourSubCategory' => $subCategory,
                    'touristCategory' => $touristType
                ]
            ]);           
            $travelPackages = json_decode($response->getBody()->getContents(),true);

            return view('travelPackage.index', [
                'pageType' => 'withHeader',
                'travelPackages' => $travelPackages['travelPackages'],
                'category' => $category,
                'subCategory' => $subCategory,
                'touristType' => $touristType
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create($category, $subCategory, $touristType)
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

            $response = $client->request('GET', env('API_URL') . '/voucherInclusion/tours',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucherInclusions = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/voucherExclusion/tours',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucherExclusions = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/travelPackage/merchant',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $merchants = json_decode($response->getBody()->getContents(),true);

            return view('travelPackage.create', [
                'pageType' => 'withHeader',
                'travelAgencies' => $travelAgencies,
                'countries' => $countries,
                'voucherInclusions' => $voucherInclusions['voucherInclusions'],
                'voucherExclusions' => $voucherExclusions['voucherExclusions'],
                'merchants' => $merchants['merchants'],
                'category' => $category,
                'subCategory' => $subCategory,
                'touristType' => $touristType,
                'voucherCategoryId' => $voucherInclusions['voucherCategoryId']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function store(Request $request, $category, $subCategory, $touristType)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            if($request->hasFile('image'))
            {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                    'primaryImage' => 'required|string'
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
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
                $response = ['errors' => array('Travel Package Image is required.'), 'message' => 'Image Error'];
                return redirect()->back()->withInput()->with([
                    'response' => $response, 
                    'pageType' => 'withHeader',
                ]);
            }

            $response = $client->request('POST', env('API_URL') . '/travelPackage/store',[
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
                    'validUntil' => $request->post('validUntil'),
                    'noOfPax' => $request->post('noOfPax'),
                    'price' => $request->post('price'), 
                    'masayaPoints' => $request->post('masayaPoints'), 
                    'voucherId' => $request->post('voucherId'),
                    'merchantId' => $request->post('merchantId'),
                    'touristCategory' => $touristType,
                    'tourCategory' => $category,
                    'tourSubCategory' => $subCategory,
                    'description' => $request->post('voucher-trixFields')['description'],
                    'itinerary' => $request->post('voucher-trixFields')['itinerary'],
                    'accommodation' => $request->post('voucher-trixFields')['accommodation'],
                    'transportation' => $request->post('voucher-trixFields')['transportation'],
                    'latitude' => $request->post('latitude'),
                    'longitude' => $request->post('longitude'),
                    'inclusions' => $request->post('inclusions'),
                    'exclusions' => $request->post('exclusions'),
                    'imagePath' => $imagePath,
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

    public function show($category, $subCategory, $touristType, $id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/travelPackage/get/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $travelPackage = json_decode($response->getBody()->getContents(),true);
        
            $response = $client->request('GET', env('API_URL') . '/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $countries = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/voucherInclusion/tours',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucherInclusions = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/voucherExclusion/tours',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucherExclusions = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/travelPackage/merchant',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $merchants = json_decode($response->getBody()->getContents(),true);

            return view('travelPackage.edit', [
                'pageType' => 'withHeader', 
                'travelPackage' => $travelPackage['travelPackage'],
                'countries' => $countries,
                'category' => $category,
                'subCategory' => $subCategory,
                'touristType' => $touristType,
                'voucherInclusions' => $voucherInclusions['voucherInclusions'],
                'voucherExclusions' => $voucherExclusions['voucherExclusions'],
                'merchants' => $merchants['merchants'],
                'voucherCategoryId' => $voucherInclusions['voucherCategoryId']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function update(Request $request, $category, $subCategory, $touristType, $id)
    {
        try {   
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $imagePath = [];
            if($request->hasFile('image'))
            {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }

                $images = $request->file('image');
                $ctr = 0;
                foreach($images as $image)
                {
                    // $imagePath[$ctr] = $image->store('travel_package_images', 'public'); 
                    $imagePath[$ctr] = Storage::disk('s3')->put('voucher_images', $image);
                    $ctr++;
                }
            }

            $status = $request->post('status') == 'on' ? 1 : 0;
            $response = $client->request('PUT', env('API_URL') . '/travelPackage/update/' . $id,[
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
                    'validUntil' => $request->post('validUntil'),
                    'noOfPax' => $request->post('noOfPax'),
                    'price' => $request->post('price'), 
                    'masayaPoints' => $request->post('masayaPoints'), 
                    'voucherId' => $request->post('voucherId'),
                    'merchantId' => $request->post('merchantId'),
                    'touristCategory' => $touristType,
                    'tourCategory' => $category,
                    'tourSubCategory' => $subCategory,
                    'description' => $request->post('voucher-trixFields')['description'],
                    'itinerary' => $request->post('voucher-trixFields')['itinerary'],
                    'accommodation' => $request->post('voucher-trixFields')['accommodation'],
                    'transportation' => $request->post('voucher-trixFields')['transportation'],
                    'latitude' => $request->post('latitude'),
                    'longitude' => $request->post('longitude'),
                    'inclusions' => $request->post('inclusions'),
                    'exclusions' => $request->post('exclusions'),
                    'imagePath' => $imagePath,
                    'toDelete' => $request->post('toDelete'),
                    'primaryImageIndex' => $request->post('primaryImage')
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
            $response = $client->request('DELETE', env('API_URL') . '/travelPackage/delete/'.$id,[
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

    public function activate($id, Request $request)
    {
        try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);
            
            $response = $client->request('PUT', env('API_URL') . '/travelPackage/activate/' . $id,[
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

    public function deactivate($id, Request $request)
    {
        try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);
            
            $response = $client->request('PUT', env('API_URL') . '/travelPackage/deactivate/' . $id,[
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

    public function upcomingTravelPackage()
    {
        try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            
            $response = $client->request('GET', env('API_URL') . '/travelPackage/transaction/sales/upcoming',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);       
            $response = json_decode($response->getBody()->getContents(),true);

            return view('travelPackage.sales.upcoming', [
                'pageType' => 'withHeader',
                'vouchers' => $response['vouchers']
            ]);
            
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function completedTravelPackage()
    {
        try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            
            $response = $client->request('GET', env('API_URL') . '/travelPackage/transaction/sales/completed',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);       
            $response = json_decode($response->getBody()->getContents(),true);

            return view('travelPackage.sales.completed', [
                'pageType' => 'withHeader',
                'vouchers' => $response['vouchers']
            ]);
            
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function cancelledTravelPackage()
    {
        try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            
            $response = $client->request('GET', env('API_URL') . '/travelPackage/transaction/sales/cancelled',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);       
            $response = json_decode($response->getBody()->getContents(),true);

            return view('travelPackage.sales.cancelled', [
                'pageType' => 'withHeader',
                'vouchers' => $response['vouchers']
            ]);
            
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function markAsComplete($id)
    {
        try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('POST', env('API_URL') . '/travelPackage/transaction/sales/markAsComplete/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);       
            $response = json_decode($response->getBody()->getContents(),true);

            $masayaPoints = $client->request('POST', env('API_URL') . '/travelPackage/transaction/sales/computeMasayaPoints/' . $response['transactionId'],[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);       
            $masayaPoints = json_decode($masayaPoints->getBody()->getContents(),true);

            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);
            
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function cancelTravelPackage($id)
    {
        try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('POST', env('API_URL') . '/travelPackage/transaction/sales/cancel/' . $id,[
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
