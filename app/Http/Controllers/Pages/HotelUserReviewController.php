<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class HotelUserReviewController extends Controller
{
    public function index(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $responseUserReviews = $client->request('GET', config('app.url').'/api/hotelUserReviews', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ], 'json' => [
                    'hotelId' => $request->input('hotelId'),
                ],
            ]);
            $responseUserReviews = json_decode($responseUserReviews->getBody()->getContents(), true);

            $responseHotels = $client->request('GET', config('app.url').'/api/public/hotel', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $responseHotels = json_decode($responseHotels->getBody()->getContents(), true);

            return view('hotelUserReviews.index', array_merge([
                'pageType' => 'withHeader',
                'hotelUserReviews' => $responseUserReviews['hotelUserReviews'],
                'hotels' => $responseHotels['hotels'],
            ], $this->getPermission()));

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function reviewsByHotelId($id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);

            $responseUserReviews = $client->request('GET', config('app.url').'/api/hotelUserReviews/'.$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $responseUserReviews = json_decode($responseUserReviews->getBody()->getContents(), true);

            $responseHotel = $client->request('GET', config('app.url').'/api/hotel/'.$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $responseHotel = json_decode($responseHotel->getBody()->getContents(), true);

            return view('hotelUserReviews.reviews', array_merge([
                'pageType' => 'withHeader',
                'hotelUserReviews' => $responseUserReviews['hotelUserReviews'],
                'hotelSubCategory' => true,
                'hotel' => $responseHotel['hotel'],
            ], $this->getPermission()));

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create()
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $responseHotels = $client->request('GET', config('app.url').'/api/public/hotel', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $responseHotels = json_decode($responseHotels->getBody()->getContents(), true);

            $responseUsers = $client->request('GET', config('app.url').'/api/user', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $responseUsers = json_decode($responseUsers->getBody()->getContents(), true);

            return view('hotelUserReviews.create', [
                'pageType' => 'withHeader',
                'hotels' => $responseHotels['hotels'],
                'users' => $responseUsers['users'],
            ]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('POST', config('app.url').'/api/hotelUserReviews/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'hotelId' => $request->input('hotelId'),
                    'userId' => $request->input('userId'),
                    'reviews' => $request->input('reviews'),
                    'cleanliness' => $request->input('cleanliness'),
                    'facilities' => $request->input('facilities'),
                    'valueForMoney' => $request->input('valueForMoney'),
                    'service' => $request->input('service'),
                    'location' => $request->input('location'),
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

    public function show($id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $responseReviews = $client->request('GET', config('app.url').'/api/hotelUserReviews/show/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $responseReviews = json_decode($responseReviews->getBody()->getContents(), true);

            $responseHotels = $client->request('GET', config('app.url').'/api/public/hotel', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $responseHotels = json_decode($responseHotels->getBody()->getContents(), true);

            $responseUsers = $client->request('GET', config('app.url').'/api/user', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $responseUsers = json_decode($responseUsers->getBody()->getContents(), true);

            return view('hotelUserReviews.edit', [
                'pageType' => 'withHeader',
                'hotelUserReviews' => $responseReviews['hotelUserReviews'],
                'hotels' => $responseHotels['hotels'],
                'users' => $responseUsers['users'],
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

    }

    public function update(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('PUT', config('app.url').'/api/hotelUserReviews/update/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'hotelId' => $request->input('hotelId'),
                    'userId' => $request->input('userId'),
                    'reviews' => $request->input('reviews'),
                    'cleanliness' => $request->input('cleanliness'),
                    'facilities' => $request->input('facilities'),
                    'valueForMoney' => $request->input('valueForMoney'),
                    'service' => $request->input('service'),
                    'location' => $request->input('location'),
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

    public function approve($id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', config('app.url').'/api/hotelUserReviews/approve/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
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

    public function unapprove($id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', config('app.url').'/api/hotelUserReviews/unapprove/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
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

    public function filterByHotel(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if ($request->hotelId == 'All') {
                $responseUserReviews = $client->request('GET', config('app.url').'/api/hotelUserReviews', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer '.$token,
                    ],
                ]);
            } else {
                $responseUserReviews = $client->request('GET', config('app.url').'/api/hotelUserReviews/filter', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer '.$token,
                    ],
                    'json' => [
                        'hotelId' => $request->get('hotelId'),
                    ],
                ]);
            }
            $responseUserReviews = json_decode($responseUserReviews->getBody()->getContents(), true);

            $responseHotels = $client->request('GET', config('app.url').'/api/public/hotel', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $responseHotels = json_decode($responseHotels->getBody()->getContents(), true);

            return view('hotelUserReviews.index', [
                'pageType' => 'withHeader',
                'hotelUserReviews' => $responseUserReviews['hotelUserReviews'],
                'hotels' => $responseHotels['hotels'],
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function approveMany(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->input('id'));
            foreach ($ids as $id) {
                $response = $client->request('GET', config('app.url').'/api/hotelUserReviews/approve/'.$id, [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer '.$token,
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

    public function unapproveMany(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->input('id'));
            foreach ($ids as $id) {
                $response = $client->request('GET', config('app.url').'/api/hotelUserReviews/unapprove/'.$id, [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer '.$token,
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

    private function getPermission(): array
    {
        return [
            'can_view' => Auth::guard('admin')->user()->hasPermissionTo('hotel management list'),
            'can_create' => Auth::guard('admin')->user()->hasPermissionTo('hotel management create'),
            'can_update' => Auth::guard('admin')->user()->hasPermissionTo('hotel management update'),
            'can_delete' => Auth::guard('admin')->user()->hasPermissionTo('hotel management delete'),
            'can_update_delete' => Auth::guard('admin')->user()->hasPermissionTo('hotel management update') ||
                Auth::guard('admin')->user()->hasPermissionTo('hotel management delete'),
        ];
    }
}
