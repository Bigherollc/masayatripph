<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;

class VoucherCategoryController extends Controller
{
    public function index()
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/voucherCategory',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $response = json_decode($response->getBody()->getContents(),true);

            return view('voucherCategory.index', [
                'pageType' => 'withHeader', 
                'voucherCategories' => $response['voucherCategories'],
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create() {
        return view('voucherCategory.create', [
            'pageType' => 'withHeader',
        ]);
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

            return view('voucherCategory.list', [
                'pageType' => 'withHeader', 
                'categories' => $categories['categories'],
                'hotel' => $hotel['hotel']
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

            $response = $client->request('POST', env('API_URL') . '/vouchercategory/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'category' => $request->input('category'),
                    'description' => $request->input('description'),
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

    public function edit($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/vouchercategory/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $category = json_decode($response->getBody()->getContents(),true);

            return view('voucherCategory.edit', [
                'pageType' => 'withHeader', 
                'category' => $category['category']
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

            $response = $client->request('PUT', env('API_URL') . '/voucherCategory/update/'. $id ,[
                'headers' => [
                    'Accept' => 'application',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'category' => $request->input('category'),
                    'description' => $request->input('description'),
                ]
            ]);  
            dd($response);
            $response = json_decode($response->getBody()->getContents(),true);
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

            $response = $client->request('DELETE', env('API_URL') . '/vouchercategory/delete/'.$id,[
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

            $response = $client->request('PUT', env('API_URL') . '/vouchercategory/deactivate/'.$id,[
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

            $response = $client->request('PUT', env('API_URL') . '/vouchercategory/activate/'.$id,[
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
                $response = $client->request('PUT', env('API_URL') . '/vouchercategory/deactivate/' . $id ,[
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

}
