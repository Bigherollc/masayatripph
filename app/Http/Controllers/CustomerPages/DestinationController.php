<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Data\DestinationData;
class DestinationController extends Controller
{
  public function index(){
        $destinations = DestinationData::all();

        $destinations = array_map(function($destination){
            return [
                'id' => $destination['id'],
                'country' => $destination['country'],
                'description' => $destination['description'],
                'images' => $destination['images'],
            ];
        }, $destinations);

        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', env('API_URL') . '/public/getCountryStatistics' ,[
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'No Auth',
            ],
            'json' => [
                'destinations' => ['Indonesia', 'Philippines', 'Singapore'],
            ]
        ]);
        $destinationDetails = json_decode($response->getBody()->getContents(),true);

        return view('customer.destinations.listDestination', [
            'destinations' => $destinations,
            'destinationCount' => optional($destinationDetails)['count'] ?? []
        ]);
    }


    public function show($id, Request $request){
        $destination = DestinationData::find($id);
        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', env('API_URL') . '/public/getDestinationDetails' ,[
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'No Auth',
            ],
            'json' => [
                'destination' => $request->post('destination'),
            ]
        ]);
        $destinationDetail = json_decode($response->getBody()->getContents(),true);
        // return $destinationDetail['hotels'];
        return view('customer.destinations.destinationDetail', [
            'destination' => $destination,
            'hotels' => $destinationDetail['hotels'],
            'tours' => $destinationDetail['tours'],
        ]);
    }
}
