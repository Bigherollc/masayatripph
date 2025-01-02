<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserType;
use Illuminate\Support\Facades\Crypt;

class SuperAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/user/superadmin/all',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $users = json_decode($response->getBody()->getContents(),true);     
            

            return view('users.superAdmin.index', [
                'pageType' => 'withHeader', 
                'users' => $users,

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create(Request $request)
    {
        try {

            $userTypes = UserType::all();

            return view('users.superAdmin.new', [
                'pageType' => 'withHeader', 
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

            $response = $client->request('POST', env('API_URL') . '/user/superadmin/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNumber' => $request->input('mobileNumber'),
                    'userTypeId' => 1,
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

            $userTypes = UserType::all();
            $id = Crypt::decryptString($id);
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/user/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $user = json_decode($response->getBody()->getContents(),true);

            return view('users.superAdmin.show', [
                'pageType' => 'withHeader', 
                'userTypes' => $userTypes,
                'user' => $user,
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
            $response = $client->request('POST', env('API_URL') . '/user/update/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNumber' => $request->input('mobileNumber'),
                    'userTypeId' => 1,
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
