<?php

namespace App\Http\Controllers\CustomerPages;

use App\Helpers\TranslateTextHelper;
use App\Http\Controllers\Controller;
use App\Services\MasayaServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Hotel;
use App\Models\VoucherSales;
use App\Models\Settings;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use App\Data\DestinationData;

class HomePageController extends Controller
{
    // public function index(Request $request)
    // {
        // $hotel = Hotel::where('subdomain', $request->hotel)->first(); 
        // $client = new \GuzzleHttp\Client();
        // $response = $client->request('GET', env('API_URL') . '/voucher/byHotel/' . $hotel->id ,[
        //     'headers' => [
        //         'Accept' => 'application/json',
        //         'Authorization' => 'No Auth',
        //     ]
        // ]);   
        // $vouchers = json_decode($response->getBody()->getContents(),true);
        
        // var_dump($vouchers);
        // if (Session::has('isLoggedIn') && Session::get('isLoggedIn') == 1) {
        //     // Get the mobile number from the session
        //     $mobileNumber = Session::get('mobileNumber');  

        //     // You can now use $mobileNumber as needed in your dashboard view
        //     return view('regularUser/landingPage', ['vouchers' => $vouchers,'mobileNumber' => $mobileNumber]);
        // }
        // else
        // {
            // return view('regularUser/landingPage', ['vouchers' => $vouchers]);
            // return view('customer.landingPage');
            // return view('regularUser/travelin', ['vouchers' => $vouchers]);
        // }
    // }

    public function index(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', env('API_URL') . '/public/country' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);
            $countries = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/rooms' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
                   
            $rooms = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/banners' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ], 
                'json' => [
                    'keyword' => $request->post('keyword')
                ]
            ]);   
                   
            $banners = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/getAllFeaturedHotels' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
                   
            $featuredHotels = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/getCountryStatistics' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ], 
                'json' => [
                    'destinations' => ['Indonesia', 'Philippines', 'Singapore'],
                ]
            ]);
            $destinations = json_decode($response->getBody()->getContents(),true);


            // ListDestination
            $listDestinations = array_map(function ($destination) {
                return [
                    'id' => $destination['id'],
                    'country' => $destination['country'],
                    'description' => $destination['description'],
                    'images' => $destination['images'],
                ];
            }, array_filter(DestinationData::all(), function ($destination) {
                return $destination['status'] === true;
            }));


            // return $rooms;
            return view('customer.landingPage', [
                'countries' => $countries,
                'rooms' => $rooms['roomTypes'],
                'banners' => $banners['banners'],
                'featuredHotels' => $featuredHotels['hotels'],
                'listDestinations' => $listDestinations,
                'destinationCount' => $destinations['count']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function community()
    {
        return view('customer.community.index');
    }

    // public function search(Request $request)
    // {
    //     try
    //     {
    //         $client = new \GuzzleHttp\Client();
    //         $response = $client->request('GET', env('API_URL') . '/voucher/search' ,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'No Auth',
    //             ], 
    //             'json' => [
    //                 'keyword' => $request->post('keyword')
    //             ]
    //         ]);   
                   
    //         $vouchers = json_decode($response->getBody()->getContents(),true);

    //         return view('regularUser.categories', [
    //             'vouchers' => $vouchers,
    //         ]);

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }

    public function search(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $dates = explode('to', $request->post('dates'));
            $startDate = date('Y-m-d', strtotime($dates[0]));
            $endDate = date('Y-m-d', strtotime($dates[1]));

            // $numbers = explode(',', $request->post('others'));
            // $adults = explode('Adults', $numbers[1]);
            // $rooms = explode('Room', $numbers[0]);
            $response = $client->request('GET', env('API_URL') . '/public/hotel/search' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ], 
                'json' => [
                    'destination' => $request->post('hotelName'),
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'noOfAdult' => 1,
                    'noOfRooms' => 1,
                ]
            ]);   
                       
            $hotel = json_decode($response->getBody()->getContents(),true);
            return redirect('/listHotel');

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function language($language)
    {
        Session::put('language', $language);
        return Session::get('language');
    }
    public function setLanguage(Request $request)
    {
        $language = $request->input('language');
        Session::put('language', $language);

        return response()->json(['success' => true]);
    }
    public function currency($currency)
    {
        Session::put('currency', $currency);
        return Session::get('currency');
    }

    public function destinationDetail(Request $request)
    {
        try
        {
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
            $destination = json_decode($response->getBody()->getContents(),true);
            // return $destination['hotels'][1]['hotel'][0];
            return view('customer.destinations.destinationDetail', [
                'hotels' => $destination['hotels'],
                'tours' => $destination['tours'],
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function translate(Request $request, MasayaServices $masayaServices)
    {
        try
        {
            $targetLanguage = Session::get('language') ? Session::get('language') : 'en';
            TranslateTextHelper::setSource('en')->setTarget($targetLanguage);
            
            $data = [];
            $ctr = 0;
            foreach($request->post('strings') as $string){
                $data[$ctr] = TranslateTextHelper::translate($string);
                $ctr++;
            }

            return $data;

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
  
}
