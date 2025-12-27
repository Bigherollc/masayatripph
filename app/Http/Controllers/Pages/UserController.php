<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use GuzzleHttp\Exception\ClientException;
use Redirect;

class UserController extends Controller
{
    public function index($userTypeId, Request $request)
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            if ($userTypeId == 1) {
                $userType = 'superAdmin';
            } elseif ($userTypeId == 2) {
                $userType = 'hotelAdmin';
            } elseif ($userTypeId == 3) {
                $userType = 'customer';
            } elseif ($userTypeId == 4) {
                $userType = 'diningAdmin';
            } else {
                return '404 Page';
            }

            $json = $userTypeId == UserType::diningAdmin() ? ['restaurantId' => $request->get('restaurantId')] : ['hotelId' => $request->get('hotelId')];

            $response = $client->request('GET', config('app.url') . '/api/user/list/' . $userTypeId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],

                'json' => $json,
            ]);

            $users = json_decode($response->getBody()->getContents(), true);

            if ($userTypeId == UserType::diningAdmin()) {
                $response = $client->request('GET', config('app.url') . '/api/dining/restaurants', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
                $restaurants = json_decode($response->getBody()->getContents(), true);

                return view('users.' . $userType . '.index', [
                    'pageType' => 'withHeader',
                    'users' => $users,
                    'restaurants' => $restaurants['restaurants'],
                ]);
            } else {
                $response = $client->request('GET', config('app.url') . '/api/hotel', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
                $hotels = json_decode($response->getBody()->getContents(), true);

                return view('users.' . $userType . '.index', [
                    'pageType' => 'withHeader',
                    'users' => $users,
                    'hotels' => $hotels['hotels'],
                ]);
            }
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create(Request $request, $userTypeId)
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if ($userTypeId == 1) {
                return view('users.superAdmin.new', [
                    'pageType' => 'withHeader',
                ]);
            } elseif ($userTypeId == 2) {
                $response = $client->request('GET', config('app.url') . '/api/hotel', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);

                $hotels = json_decode($response->getBody()->getContents(), true);

                $response = $client->request('GET', config('app.url') . '/api/userType/hotel', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
                $userTypes = json_decode($response->getBody()->getContents(), true);

                return view('users.hotelAdmin.new', [
                    'pageType' => 'withHeader',
                    'hotels' => $hotels,
                    'userTypes' => $userTypes,
                ]);
            } elseif ($userTypeId == 3) {
                $response = $client->request('GET', config('app.url') . '/api/country', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
                $response = json_decode($response->getBody()->getContents(), true);

                return view('users.customer.new', [
                    'pageType' => 'withHeader',
                    'countries' => $response,
                ]);
            } elseif ($userTypeId == 4) {
                $response = $client->request('GET', config('app.url') . '/api/dining/restaurants', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);

                $restaurants = json_decode($response->getBody()->getContents(), true);


                $response = $client->request('GET', config('app.url') . '/api/userType/dining', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
                $userTypes = json_decode($response->getBody()->getContents(), true);

                return view('users.diningAdmin.new', [
                    'pageType' => 'withHeader',
                    'restaurants' => $restaurants['restaurants'],
                    'userTypes' => $userTypes,
                ]);
            } else {
                return '404 Page';
            }
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request, $userTypeId)
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            if ($userTypeId == 1) {
                $userTypeId = UserType::superAdmin();
            } elseif ($userTypeId == 2) {
                $userTypeId = $request->input('userTypeId');
            } elseif ($userTypeId == 3) {
                $userTypeId == UserType::customer();
            } elseif ($userTypeId == 4) {
                $userTypeId == UserType::diningAdmin();
            }

            // Return error if password and confirm password do not match
            if ($request->input('password') != $request->input('confirm_password')) {
                $response = ['errors' => ['password' => ['Password and Confirm Password do not match!']], 'message' => 'Error'];

                return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            // Add to users table
            $response = $client->request('POST', config('app.url') . '/api/user/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNumber' => $request->input('mobileNumber'),
                    'userTypeId' => $userTypeId,
                    'city' => $request->input('city'),
                    'country' => $request->input('country'),
                    'birthday' => $request->input('birthday'),
                    'passport' => $request->input('passport'),
                    'password' => $request->input('password'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            // Hotel Admin User
            if ($response['message'] == 'User Created!') {
                if ($userTypeId != UserType::superAdmin() && $userTypeId != UserType::customer() && $userTypeId != UserType::diningAdmin()) {
                    $user = $response;
                    $response = $client->request('POST', config('app.url') . '/api/hotelUser/store', [
                        'headers' => [
                            'Accept' => 'application/json',
                            'Authorization' => 'Bearer ' . $token,
                        ],
                        'json' => [
                            'hotelId' => $request->input('hotelId'),
                            'userId' => $user['id'],
                            'designation' => $request->input('designation'),
                        ],
                    ]);
                    $response = json_decode($response->getBody()->getContents(), true);
                } elseif ($userTypeId == UserType::diningAdmin()) {
                    $user = $response;
                    $response = $client->request('POST', config('app.url') . '/api/diningUser/store', [
                        'headers' => [
                            'Accept' => 'application/json',
                            'Authorization' => 'Bearer ' . $token,
                        ],
                        'json' => [
                            'restaurantId' => $request->input('restaurantId'),
                            'userId' => $user['id'],
                            'designation' => $request->input('designation'),
                        ],
                    ]);
                    $response = json_decode($response->getBody()->getContents(), true);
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
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url') . '/api/user/' . $userTypeId . '/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $user = json_decode($response->getBody()->getContents(), true);

            if ($userTypeId == 1) {
                return view('users.superAdmin.show', [
                    'pageType' => 'withHeader',
                    'user' => $user,
                ]);
            } elseif ($userTypeId == 2) {
                $response = $client->request('GET', config('app.url') . '/api/hotel', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
                $hotels = json_decode($response->getBody()->getContents(), true);

                $response = $client->request('GET', config('app.url') . '/api/userType/hotel', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
                $userTypes = json_decode($response->getBody()->getContents(), true);

                return view('users.hotelAdmin.show', [
                    'pageType' => 'withHeader',
                    'user' => $user,
                    'hotels' => $hotels,
                    'userTypes' => $userTypes,
                ]);
            } elseif ($userTypeId == 4) {
                $response = $client->request('GET', config('app.url') . '/api/dining/restaurants', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
                $restaurants = json_decode($response->getBody()->getContents(), true);

                $response = $client->request('GET', config('app.url') . '/api/userType/dining', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
                $userTypes = json_decode($response->getBody()->getContents(), true);

                return view('users.diningAdmin.show', [
                    'pageType' => 'withHeader',
                    'user' => $user,
                    'restaurants' => $restaurants['restaurants'],
                    'userTypes' => $userTypes,
                ]);
            } else {
                $response = $client->request('GET', config('app.url') . '/api/country', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
                $countries = json_decode($response->getBody()->getContents(), true);

                return view('users.customer.show', [
                    'pageType' => 'withHeader',
                    'user' => $user,
                    'countries' => $countries,
                ]);
            }
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function update(Request $request, $userTypeId, $id)
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            if ($userTypeId == 1) {
                $userTypeId = UserType::superAdmin();
            } elseif ($userTypeId == 2) {
                $userTypeId = $request->input('userTypeId');
            } elseif ($userTypeId == 3) {
                $userTypeId == UserType::customer();
            } elseif ($userTypeId == 4) {
                $userTypeId == UserType::diningAdmin();
            }

            // Update users table
            $response = $client->request('POST', config('app.url') . '/api/user/update/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNumber' => $request->input('mobileNumber'),
                    'city' => $request->input('city'),
                    'country' => $request->input('country'),
                    'birthday' => $request->input('birthday'),
                    'passport' => $request->input('passport'),
                    'userId' => $request->input('userId'),
                    'userTypeId' => $userTypeId,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            // update hotel users table
            if ($userTypeId != UserType::superAdmin() && $userTypeId != UserType::customer() && $userTypeId != UserType::diningAdmin()) {
                $hotelUserId = Crypt::decryptString($request->input('hotelUserId'));
                $response = $client->request('PUT', config('app.url') . '/api/hotelUser/update/' . $hotelUserId, [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                    'json' => [
                        'hotelId' => $request->input('hotelId'),
                        'userId' => $id,
                        'designation' => $request->input('designation'),
                    ],
                ]);
                $response = json_decode($response->getBody()->getContents(), true);
            } elseif ($userTypeId == UserType::diningAdmin()) {
                $diningUserId = Crypt::decryptString($request->input('diningUserId'));
                $response = $client->request('PUT', config('app.url') . '/api/diningUser/update/' . $diningUserId, [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                    'json' => [
                        'restaurantId' => $request->input('restaurantId'),
                        'userId' => $id,
                        'designation' => $request->input('designation'),
                    ],
                ]);
                $response = json_decode($response->getBody()->getContents(), true);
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
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()['id'];

            $response = $client->request('PUT', config('app.url') . '/api/user/deactivate/' . $request->id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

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

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()['id'];

            $response = $client->request('PUT', config('app.url') . '/api/user/activate/' . $request->id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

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

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()['id'];

            $response = $client->request('DELETE', config('app.url') . '/api/user/delete/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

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

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()['id'];

            $user = null;
            if ($request->has('user_id')) {
                $user = User::find($request->user_id);
            } elseif ($request->has('id')) {
                $user = User::find($request->id);
            }

            if (!$user && $id) {
                try {
                    $decryptedId = Crypt::decryptString($id);
                    $user = User::find($decryptedId);
                } catch (\Exception $e) {
                    $user = User::find($id);
                }
            }

            if (!$user) {
                return redirect()->back()->with([
                    'response' => ['message' => 'User not found', 'status' => 'error'],
                    'pageType' => 'withHeader',
                ]);
            }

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
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->input('id'));
            foreach ($ids as $id) {
                $response = $client->request('PUT', config('app.url') . '/api/user/deactivate/' . $id, [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
            }

            $response = json_decode($response->getBody()->getContents(), true);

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
