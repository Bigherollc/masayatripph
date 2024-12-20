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

            $response = $client->request('GET', env('API_URL') . '/hotelGroup',[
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

            $response = $client->request('GET', env('API_URL') . '/country',[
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

            $response = $client->request('POST', env('API_URL') . '/hotel/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'hotelName' => $request->post('hotelName'),
                    'contactNumber' => $request->post('hotelContactNumber'),
                    'email' => $request->post('hotelEmail'),
                    'address' => $request->post('address'),
                    'city' => $request->post('city'),
                    'country' => $request->post('country'),
                    'starRating' => $request->post('starRating'),
                    'contractExpiration' => $request->post('contractExpiration'),
                    'contract' => $contract,
                ]
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            $x = 0;
            $contactPeople = [];
            while($x < $request->post('noOfContacts')) 
            {
                if(!empty($request->post('email'. $x)) && !empty($request->post('contactNumber'. $x)) && !empty($request->post('contactPerson'. $x)))
                {
                    $contactPerson = [
                        'name' => $request->post('contactPerson'. $x),
                        'email'=> $request->post('email'. $x),
                        'contactNumber'=> $request->post('contactNumber'. $x)
                    ];

                    array_push($contactPeople, $contactPerson);
                    $x++;
                }
                else
                {
                    $x++;
                }
            }

            $response = $client->request('POST', env('API_URL') . '/contactPerson/store',[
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

            $response = $client->request('GET', env('API_URL') . '/hotel/' .$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/country',[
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
                $contract = $request->post('oldContract');
            }
            
            $status = $request->post('status') == 'on' ? 1 : 0;
            $response = $client->request('PUT', env('API_URL') . '/hotel/update/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'hotelName' => $request->post('hotelName'),
                    // 'contactPerson' => $request->post('contactPerson'),
                    'contactNumber' => $request->post('hotelContactNumber'),
                    'email' => $request->post('hotelEmail'),
                    'address' => $request->post('address'),
                    'city' => $request->post('city'),
                    'country' => $request->post('country'),
                    'status' => $status,
                    'starRating' => $request->post('starRating'),
                    'contractExpiration' => $request->post('contractExpiration'),
                    'contract' => $contract,
                ]
            ]);

            $response = json_decode($response->getBody()->getContents(),true);

            $x = 0; 
            $contactPeople = [];
            while($x < $request->post('noOfContacts')) 
            {
                if(!empty($request->post('email'. $x)) && !empty($request->post('contactNumber'. $x)) && !empty($request->post('contactPerson'. $x)))
                {
                    $contactPerson = [
                        'id' => $request->post('contactPersonId'. $x),
                        'name' => $request->post('contactPerson'. $x),
                        'email'=> $request->post('email'. $x),
                        'contactNumber'=> $request->post('contactNumber'. $x)
                    ];

                    array_push($contactPeople, $contactPerson);
                    $x++;
                }
                else
                {
                    $x++;
                }
            }

            $response = $client->request('POST', env('API_URL') . '/contactPerson/update',[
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

            $response = $client->request('DELETE', env('API_URL') . '/hotel/delete/' .$id,[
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
