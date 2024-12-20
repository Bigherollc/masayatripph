<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use GuzzleHttp\Middleware;
use Session;

class ScanController extends Controller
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

           
            $response = $client->request('GET', env('API_URL') . '/scanreport/' . $eventId ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $scanreport = json_decode($response->getBody()->getContents(),true);
            
            return view('scanreport', [
                'pageType' => 'withHeader', 
                'events' => $events,
                'fields' => $fields,
                'scanreport' => $scanreport,
                'eventId' => $eventId,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

      
    }

}
