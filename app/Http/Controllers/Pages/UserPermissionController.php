<?php

namespace App\Http\Controllers\Pages;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserType;

class UserPermissionController extends Controller
{
    public function index() 
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/userPermission/all',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $userPermissions = json_decode($response->getBody()->getContents(),true);  
            // dd($userPermissions);
            
            $userTypes = UserType::all();
        
            return view('userPermission.index', [
                'pageType' => 'withHeader', 
                'userPermissions' => $userPermissions,
                'userTypes' => $userTypes,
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
            $userId = Auth::user()['id'];
    
            $response = $client->request('POST', env('API_URL') . '/userPermission/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'userTypeId' => $request->input('userTypeId'),
                    'userCreate' => $request->has('userCreate') ? 1 : 0,
                    'userRead' => $request->has('userRead') ? 1 : 0,
                    'userUpdate' => $request->has('userUpdate') ? 1 : 0,
                    'userDelete' => $request->has('userDelete') ? 1 : 0,
                    'hotelCreate' => $request->has('hotelCreate') ? 1 : 0,
                    'hotelRead' => $request->has('hotelRead') ? 1 : 0,
                    'hotelUpdate' => $request->has('hotelUpdate') ? 1 : 0,
                    'hotelDelete' => $request->has('hotelDelete') ? 1 : 0,
                    'transactionCreate' => $request->has('transactionCreate') ? 1 : 0,
                    'transactionRead' => $request->has('transactionRead') ? 1 : 0,
                    'transactionUpdate' => $request->has('transactionUpdate') ? 1 : 0,
                    'transactionDelete' => $request->has('transactionDelete') ? 1 : 0,
                    'travelCreate' => $request->has('travelCreate') ? 1 : 0,
                    'travelRead' => $request->has('travelRead') ? 1 : 0,
                    'travelUpdate' => $request->has('travelUpdate') ? 1 : 0,
                    'travelDelete' => $request->has('travelDelete') ? 1 : 0,
                    'diningCreate' => $request->has('diningCreate') ? 1 : 0,
                    'diningRead' => $request->has('diningRead') ? 1 : 0,
                    'diningUpdate' => $request->has('diningUpdate') ? 1 : 0,
                    'diningDelete' => $request->has('diningDelete') ? 1 : 0,
                    'transportationCreate' => $request->has('transportationCreate') ? 1 : 0,
                    'transportationRead' => $request->has('transportationRead') ? 1 : 0,
                    'transportationUpdate' => $request->has('transportationUpdate') ? 1 : 0,
                    'transportationDelete' => $request->has('transportationDelete') ? 1 : 0,
                    'visaCreate' => $request->has('visaCreate') ? 1 : 0,
                    'visaRead' => $request->has('visaRead') ? 1 : 0,
                    'visaUpdate' => $request->has('visaUpdate') ? 1 : 0,
                    'visaDelete' => $request->has('visaDelete') ? 1 : 0,
                    'voucherCreate' => $request->has('voucherCreate') ? 1 : 0,
                    'voucherRead' => $request->has('voucherRead') ? 1 : 0,
                    'voucherUpdate' => $request->has('voucherUpdate') ? 1 : 0,
                    'voucherDelete' => $request->has('voucherDelete') ? 1 : 0,
                ]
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

    public function update(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
    
            $response = $client->request('PUT', env('API_URL') . '/userPermission/update/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'id' => $request->input('id'),
                    'userTypeId' => $request->input('userTypeId'),
                    'userCreate' => $request->has('userCreate') ? 1 : 0,
                    'userRead' => $request->has('userRead') ? 1 : 0,
                    'userUpdate' => $request->has('userUpdate') ? 1 : 0,
                    'userDelete' => $request->has('userDelete') ? 1 : 0,
                    'hotelCreate' => $request->has('hotelCreate') ? 1 : 0,
                    'hotelRead' => $request->has('hotelRead') ? 1 : 0,
                    'hotelUpdate' => $request->has('hotelUpdate') ? 1 : 0,
                    'hotelDelete' => $request->has('hotelDelete') ? 1 : 0,
                    'transactionCreate' => $request->has('transactionCreate') ? 1 : 0,
                    'transactionRead' => $request->has('transactionRead') ? 1 : 0,
                    'transactionUpdate' => $request->has('transactionUpdate') ? 1 : 0,
                    'transactionDelete' => $request->has('transactionDelete') ? 1 : 0,
                    'travelCreate' => $request->has('travelCreate') ? 1 : 0,
                    'travelRead' => $request->has('travelRead') ? 1 : 0,
                    'travelUpdate' => $request->has('travelUpdate') ? 1 : 0,
                    'travelDelete' => $request->has('travelDelete') ? 1 : 0,
                    'diningCreate' => $request->has('diningCreate') ? 1 : 0,
                    'diningRead' => $request->has('diningRead') ? 1 : 0,
                    'diningUpdate' => $request->has('diningUpdate') ? 1 : 0,
                    'diningDelete' => $request->has('diningDelete') ? 1 : 0,
                    'transportationCreate' => $request->has('transportationCreate') ? 1 : 0,
                    'transportationRead' => $request->has('transportationRead') ? 1 : 0,
                    'transportationUpdate' => $request->has('transportationUpdate') ? 1 : 0,
                    'transportationDelete' => $request->has('transportationDelete') ? 1 : 0,
                    'visaCreate' => $request->has('visaCreate') ? 1 : 0,
                    'visaRead' => $request->has('visaRead') ? 1 : 0,
                    'visaUpdate' => $request->has('visaUpdate') ? 1 : 0,
                    'visaDelete' => $request->has('visaDelete') ? 1 : 0,
                    'voucherCreate' => $request->has('voucherCreate') ? 1 : 0,
                    'voucherRead' => $request->has('voucherRead') ? 1 : 0,
                    'voucherUpdate' => $request->has('voucherUpdate') ? 1 : 0,
                    'voucherDelete' => $request->has('voucherDelete') ? 1 : 0,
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
    

    public function delete(Request $request, $id)
    {
        try {
             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()['id'];
        
                $response = $client->request('DELETE', env('API_URL') . '/userPermission/delete/' . $request->id,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ], 
                ]);              
                $response = json_decode($response->getBody()->getContents(),true);
    

            return redirect()->back()->with([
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

            $response = $client->request('GET', env('API_URL') . '/userPermission/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $userPermissions = json_decode($response->getBody()->getContents(),true);
            
            return $userPermissions;

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }

    }
}
