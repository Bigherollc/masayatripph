<?php

namespace App\Http\Controllers\CustomerPages;

use App\Data\DestinationData;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CountryController;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    private $countryController;

    public function __construct(CountryController $countryController)
    {
        $this->countryController = $countryController;
    }

    public function index(Request $request)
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
            'destinations' => ['Indonesia', 'Philippines', 'Japan'],
        ]);
        $destinationDetails = $this->countryController->getCountryStatistics($request);

        return view('customer.destinations.listDestination', [
            'destinations' => $destinations,
            'destinationCount' => optional($destinationDetails)['count'] ?? [],
        ]);
    }

    public function show($id, Request $request)
    {
        $destination = DestinationData::find($id);
        $destinationDetail = $this->countryController->getDestinationDetails($request);

        // return $destinationDetail['hotels'];
        return view('customer.destinations.destinationDetail', [
            'destination' => $destination,
            'hotels' => $destinationDetail['hotels'],
            'tours' => $destinationDetail['tours'],
            'dinings' => $destinationDetail['dinings']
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
            'destinations' => ['Indonesia', 'Philippines', 'Japan'],
        ]);

        return $destinations;
    }
}
