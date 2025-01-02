<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use GuzzleHttp\Middleware;
use Session;

class GuestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($eventId)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/events/all',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $events = json_decode($response->getBody()->getContents(),true);
            
            $response = $client->request('GET', env('API_URL') . '/fields/' . $eventId ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $fields = json_decode($response->getBody()->getContents(),true);

           
            $response = $client->request('GET', env('API_URL') . '/guestlist/' . $eventId ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $guestlist = json_decode($response->getBody()->getContents(),true);
            
            return view('guestlist', [
                'pageType' => 'withHeader', 
                'events' => $events,
                'fields' => $fields,
                'guestlist' => $guestlist,
                'eventId' => $eventId,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

      
    }

    public function sendMany(Request $request)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('POST', env('API_URL') . '/guestlist/send/email',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'eventId' => $request->input('eventId'),
                    'guestlist' => $request->input('guestlist'),
                    'field' => $request->input('field'),
                ]
            ]);              
            $response = json_decode($response->getBody()->getContents(),true);
            
            return response()->json([
                'message' => 'Email Sent!'
            ], 201);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

      
    }

    public function create(Request $request,$eventId)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

           
            $response = $client->request('GET', env('API_URL') . '/events/all',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $events = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/fields/' . $eventId ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $fields = json_decode($response->getBody()->getContents(),true);

            
            return view('createGuest', [
                'pageType' => 'withHeader', 
                'events' => $events,
                'fields' => $fields,
                'eventId' => $eventId,  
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
           
            $response = $client->request('GET', env('API_URL') . '/events/all',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $events = json_decode($response->getBody()->getContents(),true);

            $eventId = $request->input('eventId');

            $response = $client->request('GET', env('API_URL') . '/fields/' . $eventId ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $fields = json_decode($response->getBody()->getContents(),true);

            $formValue = [];

            $formValue['eventId'] = $eventId;

            for($i=0;$i<count($fields['fields']);$i++)
            {
                    $formValue[str_replace(' ', '', $fields['fieldIds'][$i])] = $request->inputstr_replace(' ', '', $fields['fieldIds'][$i]));
            }
                 

            $response = $client->request('POST', env('API_URL') . '/guestlist/create',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => $formValue
            ]);              
            $response = json_decode($response->getBody()->getContents(),true);


            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader', 
                'events' => $events,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function show(Request $request,$guestId, $eventId)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/events/all',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $events = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/guestlist/get/' . $guestId . '/' . $eventId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $guest = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/fields/' . $eventId ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $fields = json_decode($response->getBody()->getContents(),true);
            
            return view('showGuest', [
                'pageType' => 'withHeader', 
                'events' => $events,
                'guest' => $guest,
                'fields' => $fields,
                'eventId' => $eventId,
                'guestId' => $guestId,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function update(Request $request)
    {
         try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()['id'];

            $response = $client->request('GET', env('API_URL') . '/events/all',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $events = json_decode($response->getBody()->getContents(),true);

            $eventId = $request->input('eventId');
            $guestId = $request->input('guestId');

            $response = $client->request('GET', env('API_URL') . '/fields/' . $eventId ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $fields = json_decode($response->getBody()->getContents(),true);

            $formValue = [];

            $formValue['eventId'] = $eventId;

            for($i=0;$i<count($fields['fields']);$i++)
            {
                $x = $i + 1;
                $tmp = 'field' . $x;
                $formValue[$tmp] = $request->input$tmp);
            }


            $response = $client->request('PUT', env('API_URL') . '/guestlist/update/' . $guestId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => $formValue
            ]);
            $response = json_decode($response->getBody()->getContents(),true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
                'events' => $events,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function delete(Request $request,$guestId, $eventId)
    {
         try {

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()['id'];

            $response = $client->request('GET', env('API_URL') . '/events/all',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $events = json_decode($response->getBody()->getContents(),true);


            $response = $client->request('GET', env('API_URL') . '/fields/' . $eventId ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $fields = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('POST', env('API_URL') . '/guestlist/delete/' . $guestId . '/' . $eventId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(),true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
                'events' => $events,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
