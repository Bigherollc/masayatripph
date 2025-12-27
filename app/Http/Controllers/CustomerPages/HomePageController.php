<?php

namespace App\Http\Controllers\CustomerPages;

use App\Data\DestinationData;
use App\Helpers\TranslateTextHelper;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\Pages\DiningController;
use App\Http\Controllers\RoomTypeController;
use App\Models\ContactUs;
use App\Models\GeneralSetting;
use App\Models\Hotel;
use App\Models\Post;
use App\Services\MasayaServices;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Mews\Purifier\Facades\Purifier;
use Validator;
use GuzzleHttp\Exception\ClientException;

class HomePageController extends Controller
{
    // public function index(Request $request)
    // {
    // $hotel = Hotel::where('subdomain', $request->hotel)->first();
    // $client = new \GuzzleHttp\Client();
    // $response = $client->request('GET', config('api.url') . '/api/voucher/byHotel/' . $hotel->id ,[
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

    public function index(
        Request $request,
        CountryController $countryController,
        RoomTypeController $roomTypeController,
        BannerController $bannerController,
        \App\Http\Controllers\HotelController $hotelController,
        TourController $tourController,
        DiningController $diningController
    ) {
        if (!session()->has('currency')) {
            Session::put('currency', 'USD');
        }
        try {

            $destinations = $countryController->getCountryStatistics($request);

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

            $request->merge([
                'destinations' => ['Indonesia', 'Philippines', 'Japan'],
            ]);

            // general setting
            $generalSetting = GeneralSetting::where('category', 'site_settings')->first();

            $data = [
                'countries' => $countryController->getCountries($request),
                'rooms' => $roomTypeController->fetchTopRooms($request),
                'banners' => $bannerController->getActiveBanner($request),
                // 'banners' => [],
                'featuredHotels' => $hotelController->getAllFeaturedHotels($request),
                'featuredTours'     => $tourController->getAllFeaturedTours($request),
                'featuredDinings'    => $diningController->getAllFeaturedDining($request),
                'listDestinations' => $listDestinations,
                'destinationCount' => $destinations ?? [],
                'generalSetting' => $generalSetting?->payload,
            ];

            // dd($data['featuredTours']);

            return view('customer.landingPage', $data);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function about()
    {
        return view('customer.about');
    }

    public function community()
    {
        return view('customer.community.index');
    }

    public function blogDetail($id)
    {
        $blog = Post::with(['user', 'media', 'category'])
            ->where('status', '1')
            ->select(
                'id',
                'user_id',
                'category_id',
                'title',
                'description',
                'city',
                'country',
                'is_featured',
                'status',
                'share_points',
                'created_at',
                'updated_at',
            )
            ->findOrFail($id);

        return view('customer.community.detail', compact('blog'));
    }

    // public function search(Request $request)
    // {
    //     try
    //     {
    //         $client = new \GuzzleHttp\Client();
    //         $response = $client->request('GET', config('api.url') . '/api/voucher/search' ,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'No Auth',
    //             ],
    //             'json' => [
    //                 'keyword' => $request->input('keyword')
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
        try {
            //            $client = new \GuzzleHttp\Client();
            $dates = explode('to', $request->input('dates'));
            $startDate = date('Y-m-d', strtotime($dates[0]));
            $endDate = date('Y-m-d', strtotime($dates[1]));

            // $numbers = explode(',', $request->input('others'));
            // $adults = explode('Adults', $numbers[1]);
            // $rooms = explode('Room', $numbers[0]);
            //            $response = $client->request('GET', config('app.url') . '/api/public/hotel/search' ,[
            //                'headers' => [
            //                    'Accept' => 'application/json',
            //                    'Authorization' => 'No Auth',
            //                ],
            //                'json' => [
            //                    'destination' => $request->input('hotelName'),
            //                    'startDate' => $startDate,
            //                    'endDate' => $endDate,
            //                    'noOfAdult' => 1,
            //                    'noOfRooms' => 1,
            //                ]
            //            ]);

            //            $hotel = json_decode($response->getBody()->getContents(),true);
            return redirect('/listHotel');
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function language($language)
    {
        Session::put('locale', $language);

        return Session::get('locale');
    }

    public function setLanguage(Request $request)
    {
        $language = $request->input('language');
        Session::put('locale', $language);

        return response()->json(['success' => true]);
    }

    public function currency($currency)
    {
        Session::put('currency', $currency);

        return Session::get('currency');
    }

    public function destinationDetail(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $response = $client->request('GET', config('app.url') . '/api/public/getDestinationDetails', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
                'json' => [
                    'destination' => $request->input('destination'),
                ],
            ]);
            $destination = json_decode($response->getBody()->getContents(), true);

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
        try {
            $data = [];
            $ctr = 0;
            foreach ($request->input('strings') as $string) {
                // Use Laravel's built-in translation system
                $data[$ctr] = __($string);
                $ctr++;
            }

            return $data;
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function termsCondition()
    {
        return view('customer.termsAndConditions');
    }

    public function contact()
    {
        return view('customer.contact');
    }

    public function contactSubmit(Request $request)
    {
        $rules = [
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|string|email|max:255',
            'phone' => ['nullable', 'string', 'min:7', 'max:20', 'regex:/^[0-9+\s]+$/'],
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10|max:3000',
        ];

        $messages = [
            'name.min' => 'Your name must be at least 3 characters.',
            'email.email' => 'Please provide a valid email address.',
            'message.min' => 'Your message is too short (at least 10 characters).',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $cleanData = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'subject' => $request->input('subject'),
            'message' => Purifier::clean($request->input('message')),
        ];

        ContactUs::create($cleanData);

        if ($request->expectsJson()) {
            return response()->json(['message' => "Your message has been sent successfully. We'll get back to you soon!"]);
        }

        return back()->with('success', "Your message has been sent successfully. We'll get back to you soon!");
    }
}
