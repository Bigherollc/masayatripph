<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use GuzzleHttp\Middleware;
use Session;

class RegisterController extends Controller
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
            $response = $client->request('GET', env('API_URL') . '/register/event/' . $eventId ,[
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);              
            $event = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/register/fields/' . $eventId ,[
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);              
            $fields = json_decode($response->getBody()->getContents(),true);
            
            return view('registerEvent', [
                'pageType' => 'noHeader', 
                'event' => $event[0],
                'fields' => $fields,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
      
    }

    public function register(Request $request)
    {
       
            
        $client = new \GuzzleHttp\Client();  
        $response = $client->request('GET', env('API_URL') . '/register/event/' . $request->input('eventId') ,[
            'headers' => [
                'Accept' => 'application/json',
            ]
        ]);              
        $event = json_decode($response->getBody()->getContents(),true);

        $response = $client->request('GET', env('API_URL') . '/register/fields/' . $request->input('eventId') ,[
            'headers' => [
                'Accept' => 'application/json',
            ]
        ]);              
        $fields = json_decode($response->getBody()->getContents(),true);  
        
         try {
            $response = $client->request('POST', env('API_URL') . '/register/guest',[
                'headers' => [
                    'Accept' => 'application/json',
                ], 
                'json' => [
                    'eventId' => $request->input('eventId'),
                    'field1' => $request->input('field1'),
                    'field2' => $request->input('field2'),
                    'field3' => $request->input('field3'),
                    'field4' => $request->input('field4'),
                    'field5' => $request->input('field5'),
                    'field6' => $request->input('field6'),
                    'field7' => $request->input('field7'),
                    'field8' => $request->input('field8'),
                    'field9' => $request->input('field9'),
                    'field10' => $request->input('field10'),
                ]
            ]);              
            $guestResponse = json_decode($response->getBody()->getContents(),true);

            if(isset($guestResponse['error'])) 
            {
                return redirect()->back()->withInput()->with([
                    'pageType' => 'noHeader', 
                    'event' => $event[0],
                    'fields' => $fields,
                    'error' => "Email already registered."
                ]);
            }
            else {
                $response = $client->request('POST', env('API_URL') . '/register/email/guest/' ,[
                    'headers' => [
                        'Accept' => 'application/json',
                    ],
                    'json' => [
                        'guestId' => $guestResponse['guestId'],
                        'eventId' => $request->input('eventId'),
                        'field' => 'field1',
                    ]
                ]);              
                $fields = json_decode($response->getBody()->getContents(),true);
                
                return redirect()->back()->with([
                    'pageType' => 'noHeader', 
                    'event' => $event[0],
                    'fields' => $fields,
                    'success' => "Form Submitted."
                ]);
    
            }   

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

            $fileName="";
            if($request->hasFile('image')) 
            {
                $image = $request->file('image');
                $fileName = $request->input('eventName').'-'.time().'.'.$image->getClientOriginalExtension();
                $path = 'storage';
                $image->move($path,$fileName);       
            }
            else
            {
                $fileName=$request->input('image');
            }

            $response = $client->request('POST', env('API_URL') . '/events/create',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'eventName' => $request->input('eventName'),
                    'eventLocation' => $request->input('eventLocation'),
                    'eventDate' => $request->input('eventDate'),  
                    'eventDateEnd' => $request->input('eventDateEnd'),  
                    'subject' => $request->input('subject'),  
                    'message' => $request->input('message'),  
                    'image' => $fileName,  
                    'fieldNames' => $request->input('fieldNames'),
                    'fieldNamesForQr' => $request->input('fieldNamesForQr'),
                    'printer' => $request->input('printer'),
                    'template' => $request->input('template'),
                ]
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

    public function show($id)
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

            $response = $client->request('GET', env('API_URL') . '/events/get/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $event = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/fields/get/' . $id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $fields = json_decode($response->getBody()->getContents(),true);
            
            return view('showEvent', [
                'pageType' => 'withHeader', 
                'events' => $events,
                'event' => $event,
                'fieldNames' => $fields,
                'fieldNamesForQr' => $fields,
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

            if($request->hasFile('image')) 
            {
                $image = $request->file('image');
                $fileName = $request->input('eventName').'-'.time().'.'.$image->getClientOriginalExtension();
                $path = 'storage';
                $image->move($path,$fileName);       
            }
            else
            {
                $fileName=$request->input('fileName');
            }

            $response = $client->request('PUT', env('API_URL') . '/events/update/' . $request->input('eventId'),[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'eventName' => $request->input('eventName'),
                    'eventLocation' => $request->input('eventLocation'),
                    'eventDate' => $request->input('eventDate'), 
                    'eventDateEnd' => $request->input('eventDateEnd'),   
                    'subject' => $request->input('subject'),  
                    'message' => $request->input('message'),  
                    'image' => $fileName,  
                    'fieldNames' => $request->input('fieldNames'),
                    'fieldNamesForQr' => $request->input('fieldNamesForQr'),
                    'printer' => $request->input('printer'),
                    'template' => $request->input('template'),
                ]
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
