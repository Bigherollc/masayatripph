<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HotelGroupController extends Controller
{
    public function index()
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/hotelGroup',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $hotelGroups = json_decode($response->getBody()->getContents(),true);

            return view('hotelGroup.index', [
                'pageType' => 'withHeader',
                'hotelGroups' => $hotelGroups,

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

            $response = $client->request('GET', config('app.url').'/api/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(),true);


            return view('hotel.create', [
                'pageType' => 'withHeader',
                'countries' => $response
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

            if($request->hasFile('contract'))
            {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'contract.*' => 'max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }

                $contract = $request->file('contract')->store('hotel_contracts', 'public');
            }
            else
            {
                $response = ['errors' => array('Contract is required.'), 'message' => 'Image Error'];
                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            $response = $client->request('POST', config('app.url').'/api/hotel/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'hotelName' => $request->input('hotelName'),
                    'contactNumber' => $request->input('hotelContactNumber'),
                    'email' => $request->input('hotelEmail'),
                    'address' => $request->input('address'),
                    'city' => $request->input('city'),
                    'country' => $request->input('country'),
                    'starRating' => $request->input('starRating'),
                    'contractExpiration' => $request->input('contractExpiration'),
                    'contract' => $contract,
                ]
            ]);
            $hotel = json_decode($response->getBody()->getContents(),true);

            $x = 0;
            $contactPeople = [];
            while($x < $request->input('noOfContacts'))
            {
                if(!empty($request->input('email'. $x)) && !empty($request->input('contactNumber'. $x)) && !empty($request->input('contactPerson'. $x)))
                {
                    $contactPerson = [
                        'name' => $request->input('contactPerson'. $x),
                        'email'=> $request->input('email'. $x),
                        'contactNumber'=> $request->input('contactNumber'. $x)
                    ];

                    array_push($contactPeople, $contactPerson);
                    $x++;
                }
                else
                {
                    $x++;
                }
            }

            $response = $client->request('POST', config('app.url').'/api/contactPerson/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'hotelId' => $hotel['id'],
                    'contactPeople'=> $contactPeople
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

            $response = $client->request('GET', config('app.url').'/api/hotel/' .$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $hotel = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', config('app.url').'/api/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $countries = json_decode($response->getBody()->getContents(),true);

            return view('hotel.edit', [
                'pageType' => 'withHeader',
                'hotel' => $hotel['hotel'],
                'countries' => $countries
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

            if($request->hasFile('contract'))
            {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'contract.*' => 'max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }

                $contract = $request->file('contract')->store('hotel_contracts', 'public');
            }
            else
            {
                $contract = $request->input('oldContract');
            }

            $status = $request->input('status') == 'on' ? 1 : 0;
            $response = $client->request('PUT', config('app.url').'/api/hotel/update/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'hotelName' => $request->input('hotelName'),
                    // 'contactPerson' => $request->input('contactPerson'),
                    'contactNumber' => $request->input('hotelContactNumber'),
                    'email' => $request->input('hotelEmail'),
                    'address' => $request->input('address'),
                    'city' => $request->input('city'),
                    'country' => $request->input('country'),
                    'status' => $status,
                    'starRating' => $request->input('starRating'),
                    'contractExpiration' => $request->input('contractExpiration'),
                    'contract' => $contract,
                ]
            ]);

            $response = json_decode($response->getBody()->getContents(),true);

            $x = 0;
            $contactPeople = [];
            while($x < $request->input('noOfContacts'))
            {
                if(!empty($request->input('email'. $x)) && !empty($request->input('contactNumber'. $x)) && !empty($request->input('contactPerson'. $x)))
                {
                    $contactPerson = [
                        'id' => $request->input('contactPersonId'. $x),
                        'name' => $request->input('contactPerson'. $x),
                        'email'=> $request->input('email'. $x),
                        'contactNumber'=> $request->input('contactNumber'. $x)
                    ];

                    array_push($contactPeople, $contactPerson);
                    $x++;
                }
                else
                {
                    $x++;
                }
            }

            $response = $client->request('POST', config('app.url').'/api/contactPerson/update',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'hotelId' => $id,
                    'contactPeople'=> $contactPeople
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

            $response = $client->request('DELETE', config('app.url').'/api/hotel/delete/' .$id,[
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
}
