<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\HotelUser;
use App\Models\User;
use App\Models\UserType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Crypt;

class UserController extends Controller
{
    public function index($userTypeId, Request $request)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            if($userTypeId == 1)
            {
                $userType = 'superAdmin';
            }
            else if($userTypeId == 2)
            {
                $userType = 'hotelAdmin';
            }
            else if($userTypeId == 3)
            {
                $userType = 'customer';
            }
            else
            {
                return "404 Page";
            }

            $response = $client->request('GET', env('API_URL') . '/user/list/'. $userTypeId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'hotelId' => $request->get('hotelId')
                ]
            ]);        
            $users = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', env('API_URL') . '/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $hotels = json_decode($response->getBody()->getContents(), true);

            // return $users;

            return view('users.'.$userType.'.index', [
                'pageType' => 'withHeader', 
                'users' => $users,
                'hotels' => $hotels['hotels']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create(Request $request, $userTypeId)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if($userTypeId == 1)
            {
                return view('users.superAdmin.new', [
                    'pageType' => 'withHeader',
                ]);
            }
            else if($userTypeId == 2)
            {
                $response = $client->request('GET', env('API_URL') . '/hotel',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);

                $hotels = json_decode($response->getBody()->getContents(),true);

                $response = $client->request('GET', env('API_URL') . '/userType/hotel',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);        
                $userTypes = json_decode($response->getBody()->getContents(), true);
                return view('users.hotelAdmin.new', [
                    'pageType' => 'withHeader',
                    'hotels' => $hotels,
                    'userTypes' => $userTypes
                ]);
            }
            else if($userTypeId == 3)
            {
                $response = $client->request('GET', env('API_URL') . '/country',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);           
                $response = json_decode($response->getBody()->getContents(),true);

                return view('users.customer.new', [
                    'pageType' => 'withHeader',
                    'countries' => $response
                ]);
            }
            else
            {
                return "404 Page";
            }

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function store(Request $request, $userTypeId)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            if($userTypeId == 1)
            {
                $userTypeId = UserType::superAdmin();
            }
            else if($userTypeId == 2)
            {
                $userTypeId = $request->post('userTypeId');
            }
            else if($userTypeId == 3)
            {
                $userTypeId == UserType::customer();
            }

            // Add to users table
            $response = $client->request('POST', env('API_URL') . '/user/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'firstName' => $request->post('firstName'),
                    'lastName' => $request->post('lastName'),
                    'email' => $request->post('email'),
                    'mobileNumber' => $request->post('mobileNumber'),
                    'userTypeId' => $userTypeId,
                    'city'=> $request->post('city'),
                    'country' => $request->post('country'),
                    'birthday' => $request->post('birthday'),
                    'passport' => $request->post('passport'),
                ]
            ]);              
            $response = json_decode($response->getBody()->getContents(),true);

            // Hotel Admin User
            if($response['message']=='User Created!')
            {
                if($userTypeId != UserType::superAdmin() && $userTypeId != UserType::customer())
                {
                    $user = $response;
                    $response = $client->request('POST', env('API_URL') . '/hotelUser/store',[
                        'headers' => [
                            'Accept' => 'application/json',
                            'Authorization' => 'Bearer ' . $token,
                        ], 
                        'json' => [
                            'hotelId' => $request->post('hotelId'),
                            'userId' => $user['id'],
                            'designation' => $request->post('designation')
                        ]
                    ]);              
                    $response = json_decode($response->getBody()->getContents(),true);
                }
            }

            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader', 
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function show($userTypeId, $id)
    {
        try {

            $id = Crypt::decryptString($id);
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/user/' . $userTypeId .'/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $user = json_decode($response->getBody()->getContents(),true);
            
            if($userTypeId==1)
            {
                return view('users.superAdmin.show', [
                    'pageType' => 'withHeader',
                    'user' => $user,
                ]);
            }
            else if($userTypeId==2)
            {
                $response = $client->request('GET', env('API_URL') . '/hotel',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);              
                $hotels = json_decode($response->getBody()->getContents(),true);

                $response = $client->request('GET', env('API_URL') . '/userType/hotel',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);        
                $userTypes = json_decode($response->getBody()->getContents(), true);

                return view('users.hotelAdmin.show', [
                    'pageType' => 'withHeader',
                    'user' => $user,
                    'hotels' => $hotels,
                    'userTypes' => $userTypes
                ]);
            }
            else
            {
                $response = $client->request('GET', env('API_URL') . '/country',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);           
                $countries = json_decode($response->getBody()->getContents(),true);

                return view('users.customer.show', [
                    'pageType' => 'withHeader',
                    'user' => $user,
                    'countries' => $countries
                ]);
            }


        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function update(Request $request, $userTypeId, $id)
    {
         try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            
            $id = Crypt::decryptString($id);
            if($userTypeId == 1)
            {
                $userTypeId = UserType::superAdmin();
            }
            else if($userTypeId == 2)
            {
                $userTypeId = $request->post('userTypeId');
            }
            else if($userTypeId == 3)
            {
                $userTypeId == UserType::customer();
            }

            // Update users table
            $response = $client->request('POST', env('API_URL') . '/user/update/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'firstName' => $request->post('firstName'),
                    'lastName' => $request->post('lastName'),
                    'email' => $request->post('email'),
                    'mobileNumber' => $request->post('mobileNumber'),
                    'city'=> $request->post('city'),
                    'country' => $request->post('country'),
                    'birthday' => $request->post('birthday'),
                    'passport' => $request->post('passport'),
                    'userId' => $request->post('userId'),
                    'userTypeId' => $userTypeId
                ]
            ]);              
            $response = json_decode($response->getBody()->getContents(),true);
            
            // update hotel users table
            if($userTypeId != UserType::superAdmin() && $userTypeId != UserType::customer())
            {
                $hotelUserId = Crypt::decryptString($request->post('hotelUserId'));
                $response = $client->request('PUT', env('API_URL') . '/hotelUser/update/' . $hotelUserId,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ], 
                    'json' => [
                        'hotelId' => $request->post('hotelId'),
                        'userId' => $id,
                        'designation' => $request->post('designation')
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


    public function deactivate(Request $request, $id)
    {
        try {
             
             $client = new \GuzzleHttp\Client();
             $token = Auth::user()->createToken('auth_token')->plainTextToken;
             $userId = Auth::user()['id'];
            
 
             $response = $client->request('PUT', env('API_URL') . '/user/deactivate/' . $request->id,[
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

    public function activate(Request $request, $id)
    {
        try {
             
             $client = new \GuzzleHttp\Client();
             $token = Auth::user()->createToken('auth_token')->plainTextToken;
             $userId = Auth::user()['id'];
            
 
             $response = $client->request('PUT', env('API_URL') . '/user/activate/' . $request->id,[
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

    public function delete(Request $request, $id)
    {
        try {
             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()['id'];


            $response = $client->request('DELETE', env('API_URL') . '/user/delete/' . $id,[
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

    public function reset(Request $request, $id)
    {
        try {
             
             $client = new \GuzzleHttp\Client();
             $token = Auth::user()->createToken('auth_token')->plainTextToken;
             $userId = Auth::user()['id'];
            
             $user = User::find($request->id);

             $status = Password::sendResetLink(['email' => $user->email]);
 
             return redirect()->back()->with([
                //  'response' => $status, 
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

            $ids = explode(',', $request->post('id'));
            foreach($ids as $id)
            {
                $response = $client->request('PUT', env('API_URL') . '/user/deactivate/' . $id ,[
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

    public function profile()
    {
        try {
            $id = Auth::id();
            $user = User::where('id', $id)->first();
            return view('users.profile.index', [
                'pageType' => 'withHeader', 
                'user' => $user,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
    public function editProfile($id)
    {
        try {
            $id = Crypt::decryptString($id);
            $user = User::where('id', $id)->first();
            return view('users.profile.edit', [
                'pageType' => 'withHeader', 
                'user' => $user,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
 



}
