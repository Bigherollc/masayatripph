<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Http\Requests\RatePlanRequest;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class RatePlanController extends Controller
{
    public function index($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/hotel/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/ratePlan/active/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $ratePlans = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/ratePlan/obsolete/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $obsoleteRatePlans = json_decode($response->getBody()->getContents(),true);

            // return $ratePlans['ratePlans'];
            return view('ratePlan.index', [
                'pageType' => 'withHeader', 
                'ratePlans' => $ratePlans,
                'hotelSubCategory' => true,
                'hotel' => $hotel['hotel'],
                'obsoleteRatePlans' => $obsoleteRatePlans
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/hotel/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/amenity',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $amenities = json_decode($response->getBody()->getContents(),true);

            return view('ratePlan.create', [
                'pageType' => 'withHeader',
                'hotelSubCategory' => true,
                'hotel' => $hotel['hotel'],
                'amenities' => $amenities['amenities']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function store(Request $request, $id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);

            $response = $client->request('POST', env('API_URL') . '/ratePlan/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'planName' => $request->input('planName'),
                    'validFrom' => $request->input('validFrom'),
                    'validUntil' => $request->input('validUntil'),
                    'inclusions' => $request->input('inclusions'),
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

    public function show($id, $hotelId)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($hotelId);
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/ratePlan/get/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $ratePlan = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/hotel/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/amenity',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $amenities = json_decode($response->getBody()->getContents(),true);
            
            $ctr = 0;
            foreach($amenities['amenities'] as $amenity)
            { 
                $amenities['amenities'][$ctr]['isChecked'] = 0;
                foreach($ratePlan['ratePlan']['inclusion'] as $inclusion)
                {
                    if($inclusion['amenityId'] == $amenity['id'])
                    {
                        $amenities['amenities'][$ctr]['isChecked'] = 1;
                    }
                }
                $ctr++;
            }

            return view('ratePlan.edit', [
                'pageType' => 'withHeader',
                'hotelSubCategory' => true,
                'hotel' => $hotel['hotel'],
                'amenities' => $amenities['amenities'],
                'ratePlan' => $ratePlan['ratePlan']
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

            $response = $client->request('PUT', env('API_URL') . '/ratePlan/update/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'planName' => $request->input('planName'),
                    'validFrom' => $request->input('validFrom'),
                    'validUntil' => $request->input('validUntil'),
                    'inclusions' => $request->input('inclusions'),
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

    public function delete($id) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('DELETE', env('API_URL') . '/ratePlan/delete/'.$id,[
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
