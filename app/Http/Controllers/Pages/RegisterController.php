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
        $response = $client->request('GET', env('API_URL') . '/register/event/' . $request->post('eventId') ,[
            'headers' => [
                'Accept' => 'application/json',
            ]
        ]);              
        $event = json_decode($response->getBody()->getContents(),true);

        $response = $client->request('GET', env('API_URL') . '/register/fields/' . $request->post('eventId') ,[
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
                    'eventId' => $request->post('eventId'),
                    'field1' => $request->post('field1'),
                    'field2' => $request->post('field2'),
                    'field3' => $request->post('field3'),
                    'field4' => $request->post('field4'),
                    'field5' => $request->post('field5'),
                    'field6' => $request->post('field6'),
                    'field7' => $request->post('field7'),
                    'field8' => $request->post('field8'),
                    'field9' => $request->post('field9'),
                    'field10' => $request->post('field10'),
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
                        'eventId' => $request->post('eventId'),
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
                $fileName = $request->post('eventName').'-'.time().'.'.$image->getClientOriginalExtension();
                $path = 'storage';
                $image->move($path,$fileName);       
            }
            else
            {
                $fileName=$request->post('image');
            }

            $response = $client->request('POST', env('API_URL') . '/events/create',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'eventName' => $request->post('eventName'),
                    'eventLocation' => $request->post('eventLocation'),
                    'eventDate' => $request->post('eventDate'),  
                    'eventDateEnd' => $request->post('eventDateEnd'),  
                    'subject' => $request->post('subject'),  
                    'message' => $request->post('message'),  
                    'image' => $fileName,  
                    'fieldNames' => $request->post('fieldNames'),
                    'fieldNamesForQr' => $request->post('fieldNamesForQr'),
                    'printer' => $request->post('printer'),
                    'template' => $request->post('template'),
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
                $fileName = $request->post('eventName').'-'.time().'.'.$image->getClientOriginalExtension();
                $path = 'storage';
                $image->move($path,$fileName);       
            }
            else
            {
                $fileName=$request->post('fileName');
            }

            $response = $client->request('PUT', env('API_URL') . '/events/update/' . $request->post('eventId'),[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'eventName' => $request->post('eventName'),
                    'eventLocation' => $request->post('eventLocation'),
                    'eventDate' => $request->post('eventDate'), 
                    'eventDateEnd' => $request->post('eventDateEnd'),   
                    'subject' => $request->post('subject'),  
                    'message' => $request->post('message'),  
                    'image' => $fileName,  
                    'fieldNames' => $request->post('fieldNames'),
                    'fieldNamesForQr' => $request->post('fieldNamesForQr'),
                    'printer' => $request->post('printer'),
                    'template' => $request->post('template'),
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
