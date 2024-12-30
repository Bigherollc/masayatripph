<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use App\Models\Hotel;
use App\Models\Voucher;
use App\Models\VoucherCategory;
use Illuminate\Support\Facades\Validator;

class VoucherController extends Controller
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

            return view('voucher.index', [
                'pageType' => 'withHeader', 
                'hotels' => $hotels['hotels'],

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
             // Check if the 'image' input field is empty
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
                $imagePath = [];
                $ctr = 0;
                foreach($images as $image)
                {
                    $imagePath[$ctr] = $image->store('voucher_images', 'public'); // Store the image in the storage/app/public directory
                    $ctr++;
                }
            }
            else
            {
                $response = ['errors' => array('Voucher Image is required.'), 'message' => 'Image Error'];
                return redirect()->back()->withInput()->with([
                    'response' => $response, 
                    'pageType' => 'withHeader',
                ]);
            }

            $response = $client->request('POST', env('API_URL') . '/voucher/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'hotelId' => $request->input('hotelId'),
                    'categoryId' => $request->input('categoryId'),
                    'voucherName' => $request->input('voucherName'),
                    'description' => $request->input('description'),
                    'originalPrice' => $request->input('originalPrice'),
                    'discountedPrice' => $request->input('discountedPrice'),
                    'percentDiscount' => $request->input('percentDiscount'),
                    'promoStart' => $request->input('promoStart'),
                    'promoEnd' => $request->input('promoEnd'),
                ]
            ]);       
            
            $response = json_decode($response->getBody()->getContents(),true);
            if($response['message']=="Voucher Created!")
            { 
                $voucher = $response;
                $response = $client->request('POST', env('API_URL') . '/voucherimage/store',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ], 
                    'json' => [
                        'voucherId' => $voucher['voucherId'],
                        'imagePath' => $imagePath,
                    ]
                ]);       
                
                $response = json_decode($response->getBody()->getContents(),true);

                $response = $client->request('POST', env('API_URL') . '/voucherhighlight/store',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ], 
                    'json' => [
                        'voucherId' => $voucher['voucherId'],
                        'highlights' => $request->input('highlights'),
                    ]
                ]);       
                
                $response = json_decode($response->getBody()->getContents(),true);
            }
            

            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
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

            $response = $client->request('GET', env('API_URL') . '/voucher/hotel/' . $hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $vouchers = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/vouchercategory/hotel/active/' . $hotelId,[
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

            return view('voucher.list', [
                'pageType' => 'withHeader', 
                'vouchers' => $vouchers['vouchers'],
                'hotel' => $hotel['hotel'],
                'categories' => $categories['categories']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

    }

    public function edit($id, Request $request)
    {
        try {  
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);

            $response = $client->request('GET', env('API_URL') . '/voucher/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucher = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/vouchercategory/hotel/active/' . $voucher['voucher']['hotelId'],[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $categories = json_decode($response->getBody()->getContents(),true);

            $discountedPrice = $voucher['voucher']['originalPrice'] - ($voucher['voucher']['originalPrice'] * ($voucher['voucher']['percentDiscount'] / 100));

            return view('voucher.edit', [
                'pageType' => 'withHeader', 
                'voucher' => $voucher['voucher'],
                'categories' => $categories['categories'],
                'discountedPrice' => $discountedPrice
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function update(Request $request)
    {
        try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            // Check if the 'image' input field is empty
            $imagePath = $request->input('imagePath');
            $newImageUpload = false; // not updated or no new image have been uploaded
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
                $imagePath = [];
                $ctr = 0;
                foreach($images as $image)
                {
                    $imagePath[$ctr] = $image->store('voucher_images', 'public'); // Store the image in the storage/app/public directory
                    $ctr++;
                }
                $newImageUpload = true; // new images have been uploaded
            }

            $response = $client->request('PUT', env('API_URL') . '/voucher/update',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'id' => $request->input('id'),
                    'hotelId' => $request->input('hotelId'),
                    'categoryId' => $request->input('categoryId'),
                    'voucherName' => $request->input('voucherName'),
                    'description' => $request->input('description'),
                    'originalPrice' => $request->input('originalPrice'),
                    'discountedPrice' => $request->input('discountedPrice'),
                    'percentDiscount' => $request->input('percentDiscount'),
                    'promoStart' => $request->input('promoStart'),
                    'promoEnd' => $request->input('promoEnd'),
                ]
            ]);       
            
            $response = json_decode($response->getBody()->getContents(),true);

            if($response['message'] == "Voucher Updated!")
            {
                $voucher = $response;
                $response = $client->request('PUT', env('API_URL') . '/voucherimage/update',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ], 
                    'json' => [
                        'voucherId' => $voucher['voucherId'],
                        'imagePath' => $imagePath,
                        'newImageUpload' => $newImageUpload
                    ]
                ]);       
                
                $response = json_decode($response->getBody()->getContents(),true);
    
                $response = $client->request('PUT', env('API_URL') . '/voucherhighlight/update',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ], 
                    'json' => [
                        'voucherId' => $voucher['voucherId'],
                        'highlights' => $request->input('highlights'),
                    ]
                ]);       
                
                $response = json_decode($response->getBody()->getContents(),true);
            }

            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);
            
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function delete($id, Request $request)
    {
        try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);
            
            $response = $client->request('DELETE', env('API_URL') . '/voucher/delete/' . $id,[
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

    public function activate($id, Request $request)
    {
        try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);
            
            $response = $client->request('PUT', env('API_URL') . '/voucher/activate/' . $id,[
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
            
            $response = $client->request('PUT', env('API_URL') . '/voucher/deactivate/' . $id,[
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

    public function deactivateMany(Request $request)
    {   
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->input('id'));
            foreach($ids as $id)
            {
                $response = $client->request('PUT', env('API_URL') . '/voucher/deactivate/' . $id ,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);
            }
            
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
