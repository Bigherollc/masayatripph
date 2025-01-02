<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/settings',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $settings = json_decode($response->getBody()->getContents(),true);
            return view('settings.index', [
                'pageType' => 'withHeader', 
                'settings' => $settings,

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create()
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            // $hotelName = "";
            // if(Auth::user()->userRole[0]->roleId != 1)
            // {
                // $hotelId = Auth::user()->userRole[0]->hotelId;
                // $response = $client->request('GET', env('API_URL') . '/hotel/name/' .$hotelId,[
                //     'headers' => [
                //         'Accept' => 'application/json',
                //         'Authorization' => 'Bearer ' . $token,
                //     ]
                // ]);
                // $hotelName = json_decode($response->getBody()->getContents(),true);
                // $hotelName = $hotelName['hotelName'];
            // }

            $response = $client->request('GET', env('API_URL') . '/settings/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotels = json_decode($response->getBody()->getContents(),true);

            return view('settings.create', [
                'pageType' => 'withHeader', 
                'hotels' => $hotels['hotels'],
                // 'hotelName' => $hotelName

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
            $validation = [];
            $backgroundImagePath = "";
            $backgroundColor= "";
            $logoPath = "";

            if($request->input('background') == "Image") {
                if($request->hasFile('backgroundImage'))
                {
                    $validator = Validator::make($request->all(), [
                        'backgroundImage' => 'mimes:jpeg,jpg,png|max:2048',
                    ]);
                    if($validator->fails())
                    {
                        $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                        return redirect()->back()->withInput()->with([
                            'response' => $response, 
                            'pageType' => 'withHeader',
                        ]);
                    }
                    $backgroundImage = $request->file('backgroundImage');
                    $backgroundImagePath = $backgroundImage->store('settings_images', 'public'); 
                }
            }

            if($request->input('background') == "Color") {
                $backgroundColor = $request->input('backgroundColor');
            }

            if($request->hasFile('logo'))
            {
                $validator = Validator::make($request->all(), [
                    'logo' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }
                $logo = $request->file('logo');
                $logoPath = $logo->store('settings_images', 'public'); 

            }

            if($request->hasFile('banner'))
            {
                $validator = Validator::make($request->all(), [
                    'banner.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);

                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }
                
                $banners = $request->file('banner');
                $bannerPath = [];
                $bannerCtr = 0;
                foreach ($banners as $banner) {
                    $bannerPath[$bannerCtr] = $banner->store('settings_images', 'public'); 
                    $bannerCtr++;
                }
            }

            $response = $client->request('POST', env('API_URL') . '/settings/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'hotelId' => $request->input('hotel'),
                    'navBarColor' => $request->input('navBarColor'),
                    'tabColor' => $request->input('tabColor'),
                    'backgroundColor' => $backgroundColor,
                    'backgroundImage' => $backgroundImagePath,
                    'logo' => $logoPath,
                    'banner' => $bannerPath,
                    'fontStyle' => $request->input('fontStyle'),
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

    public function show(Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);

            $response = $client->request('GET', env('API_URL') . '/settings/hotel/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $settings = json_decode($response->getBody()->getContents(),true);

            $hotelId = Auth::user()->userRole[0]->hotelId;
            $response = $client->request('GET', env('API_URL') . '/hotel/name/' .$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $hotelName = json_decode($response->getBody()->getContents(),true);
            $hotelName = $hotelName['hotelName'];

            return view('settings.details', [
                'pageType' => 'withHeader', 
                'settings' => $settings['settings'],
                'hotelName' => $hotelName

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function edit(Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);

            $hotelName = "";
            if(Auth::user()->userRole[0]->roleId != 1)
            {
                $hotelId = Auth::user()->userRole[0]->hotelId;
                $response = $client->request('GET', env('API_URL') . '/hotel/name/' .$hotelId,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);
                $hotelName = json_decode($response->getBody()->getContents(),true);
                $hotelName = $hotelName['hotelName'];
            }

            $response = $client->request('GET', env('API_URL') . '/settings/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotels = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/settings/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $settings = json_decode($response->getBody()->getContents(),true);
            return view('settings.edit', [
                'pageType' => 'withHeader', 
                'hotels' => $hotels['hotels'],
                'settings' => $settings['settings'],
                'hotelName' => $hotelName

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

            // initial value of images
            $backgroundImagePath = $request->input('savedBackgroundImage');
            $logoPath = $request->input('savedLogo');
            $bannerPath = [$request->input('savedBanner0'),$request->input('savedBanner1'),$request->input('savedBanner2')];

            if($request->input('background') == "Image") {
                if($request->hasFile('backgroundImage'))
                {
                    // Custom validation for file to upload
                    $validator = Validator::make($request->all(), [
                        'backgroundImage' => 'mimes:jpeg,jpg,png|max:2048',
                    ]);
                    if($validator->fails())
                    {
                        $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                        return redirect()->back()->withInput()->with([
                            'response' => $response, 
                            'pageType' => 'withHeader',
                        ]);
                    }
                    $backgroundImage = $request->file('backgroundImage');
                    $backgroundImagePath = $backgroundImage->store('settings_images', 'public'); 
                }
            }

            if($request->input('background') == "Color") {
                $backgroundColor = $request->input('backgroundColor');
            }

            if($request->hasFile('logo'))
            {
                $validator = Validator::make($request->all(), [
                    'logo' => 'mimes:jpeg,jpg,png|max:2048',
                ]);

                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }
                $logo = $request->file('logo');
                $logoPath = $logo->store('settings_images', 'public'); 
            }

            if($request->hasFile('banner'))
            {
                $validator = Validator::make($request->all(), [
                    'banner.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }

                $banners = $request->file('banner');
                $bannerPath = [];
                $bannerCtr = 0;
                foreach ($banners as $banner) {
                    $bannerPath[$bannerCtr] = $banner->store('settings_images', 'public'); 
                    $bannerCtr++;
                }

            }

            $response = $client->request('PUT', env('API_URL') . '/settings/update',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'id' => $request->input('id'),
                    'hotelId' => $request->input('hotel'),
                    'navBarColor' => $request->input('navBarColor'),
                    'tabColor' => $request->input('tabColor'),
                    'background' => $request->input('background'),
                    'backgroundColor' => $request->input('backgroundColor'),
                    'backgroundImage' => $backgroundImagePath,
                    'logo' => $logoPath,
                    'banner' => $bannerPath,
                    'fontStyle' => $request->input('fontStyle'),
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

    public function activate(Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);

            $response = $client->request('PUT', env('API_URL') . '/settings/activate/' .$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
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

    public function deactivate(Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);

            $response = $client->request('PUT', env('API_URL') . '/settings/deactivate/' .$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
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

    public function delete(Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);

            $response = $client->request('DELETE', env('API_URL') . '/settings/delete/' .$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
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

    public function deactivateMany(Request $request)
    {   
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->input('id'));
            foreach($ids as $id)
            {
                $response = $client->request('PUT', env('API_URL') . '/settings/deactivate/' . $id ,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);
            }
            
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
