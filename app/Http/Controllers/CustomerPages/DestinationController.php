<?php

namespace App\Http\Controllers\CustomerPages;

use App\Data\DestinationData;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CountryController;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request, CountryController $countryController)
    {
        $destinations = DestinationData::all();

        $destinations = array_map(function ($destination) {
            return [
                'id' => $destination['id'],
                'country' => $destination['country'],
                'description' => $destination['description'],
                'images' => $destination['images'],
            ];
        }, $destinations);

        $request->merge([
            'destinations' => ['Indonesia', 'Philippines', 'Singapore'],
        ]);
        $destinationDetails = $countryController->getCountryStatistics($request);

        return view('customer.destinations.listDestination', [
            'destinations' => $destinations,
            'destinationCount' => optional($destinationDetails)['count'] ?? [],
        ]);
    }

    public function show($id, Request $request)
    {
        $destination = DestinationData::find($id);
        $client = new \GuzzleHttp\Client;
        $response = $client->request('GET', env('API_URL').'/public/getDestinationDetails', [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'No Auth',
            ],
            'json' => [
                'destination' => $request->input('destination'),
            ],
        ]);
        $destinationDetail = json_decode($response->getBody()->getContents(), true);

        // return $destinationDetail['hotels'];
        return view('customer.destinations.destinationDetail', [
            'destination' => $destination,
            'hotels' => $destinationDetail['hotels'],
            'tours' => $destinationDetail['tours'],
        ]);
    }

    // APIs
    public function getDestinations(Request $request) {
        $destinations = DestinationData::all();

        $destinations = array_map(function ($destination) {
            return [
                'id' => $destination['id'],
                'country' => $destination['country'],
                'description' => $destination['description'],
                'images' => $destination['images'],
            ];
        }, $destinations);

        $request->merge([
            'destinations' => ['Indonesia', 'Philippines', 'Singapore'],
        ]);

        return $destinations;
    }
}
