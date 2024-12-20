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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $responseUserReviews = $client->request('GET', env('API_URL') . '/hotelUserReviews',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],'json' => [
                    'hotelId' => $request->post('hotelId')
                ]
            ]);        
            $responseUserReviews = json_decode($responseUserReviews->getBody()->getContents(),true);

            $responseHotels = $client->request('GET', env('API_URL') . '/public/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $responseHotels = json_decode($responseHotels->getBody()->getContents(),true);

            return view('hotelUserReviews.index', [
                'pageType' => 'withHeader', 
                'hotelUserReviews' => $responseUserReviews['hotelUserReviews'],
                'hotels' => $responseHotels['hotels'],
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function reviewsByHotelId($id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);


            $responseUserReviews = $client->request('GET', env('API_URL') . '/hotelUserReviews/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $responseUserReviews = json_decode($responseUserReviews->getBody()->getContents(),true);

            $responseHotel = $client->request('GET', env('API_URL') . '/hotel/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $responseHotel = json_decode($responseHotel->getBody()->getContents(),true);

            return view('hotelUserReviews.reviews', [
                'pageType' => 'withHeader', 
                'hotelUserReviews' => $responseUserReviews['hotelUserReviews'],
                'hotelSubCategory' => true,
                'hotel' => $responseHotel['hotel'],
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
            
            $responseHotels = $client->request('GET', env('API_URL') . '/public/hotel', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token
                ]
            ]);
            $responseHotels = json_decode($responseHotels->getBody()->getContents(), true);

            $responseUsers = $client->request('GET', env('API_URL') . '/user', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token
                ]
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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('POST', env('API_URL') . '/hotelUserReviews/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'hotelId' => $request->post('hotelId'),
                    'userId' => $request->post('userId'),
                    'reviews' => $request->post('reviews'),
                    'cleanliness' => $request->post('cleanliness'),
                    'facilities' => $request->post('facilities'),
                    'valueForMoney' => $request->post('valueForMoney'),
                    'service' => $request->post('service'),
                    'location' => $request->post('location'),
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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $responseReviews = $client->request('GET', env('API_URL') . '/hotelUserReviews/show/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $responseReviews = json_decode($responseReviews->getBody()->getContents(),true);

            $responseHotels = $client->request('GET', env('API_URL') . '/public/hotel', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token
                ]
            ]);
            $responseHotels = json_decode($responseHotels->getBody()->getContents(),true);

            $responseUsers = $client->request('GET', env('API_URL') . '/user', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token
                ]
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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('PUT', env('API_URL') . '/hotelUserReviews/update/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'hotelId' => $request->post('hotelId'),
                    'userId' => $request->post('userId'),
                    'reviews' => $request->post('reviews'),
                    'cleanliness' => $request->post('cleanliness'),
                    'facilities' => $request->post('facilities'),
                    'valueForMoney' => $request->post('valueForMoney'),
                    'service' => $request->post('service'),
                    'location' => $request->post('location'),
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

    public function approve($id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', env('API_URL') . '/hotelUserReviews/approve/'.$id,[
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

    public function unapprove($id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', env('API_URL') . '/hotelUserReviews/unapprove/'.$id,[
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

    public function filterByHotel(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if ($request->hotelId == 'All') {
                $responseUserReviews = $client->request('GET', env('API_URL') . '/hotelUserReviews',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);        
            }
            else {
                $responseUserReviews = $client->request('GET', env('API_URL') . '/hotelUserReviews/filter',[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                    'json' => [
                        'hotelId' => $request->get('hotelId')
                    ]
                    ]);
            }
            $responseUserReviews = json_decode($responseUserReviews->getBody()->getContents(),true);

            $responseHotels = $client->request('GET', env('API_URL') . '/public/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $responseHotels = json_decode($responseHotels->getBody()->getContents(),true);

            return view('hotelUserReviews.index', [
                'pageType' => 'withHeader', 
                'hotelUserReviews' => $responseUserReviews['hotelUserReviews'],
                'hotels' => $responseHotels['hotels'],
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function approveMany(Request $request) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->post('id'));
            foreach($ids as $id) {
                $response = $client->request('GET', env('API_URL') . '/hotelUserReviews/approve/'.$id,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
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

    public function unapproveMany(Request $request) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->post('id'));
            foreach($ids as $id) {
                $response = $client->request('GET', env('API_URL') . '/hotelUserReviews/unapprove/'.$id,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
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
}
