<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BannerController extends Controller
{
    public function index()
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/banner',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $banners = json_decode($response->getBody()->getContents(),true);

            $isSetBannerVideo = 0;
            $isSetBannerImage = 0;
            foreach($banners['banners'] as $banner)
            {
                if($banner['status'] == 1 && $banner['banner'] == 'video')
                {
                    $isSetBannerVideo = 1;
                }

                if($banner['status'] == 1 && $banner['banner'] == 'image')
                {
                    $isSetBannerImage = 1;
                }
            }
            return view('settings.banner.index', [
                'pageType' => 'withHeader', 
                'banners' => $banners,
                'isSetBannerVideo' => $isSetBannerVideo,
                'isSetBannerImage' => $isSetBannerImage

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function uploadVideo(Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if($request->hasFile('video'))
            {
                $validator = Validator::make($request->all(), [
                    'video' => 'max:6144',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }
                // $path = $request->video->store('banners', 'public');
                $path = Storage::disk('s3')->put('banners', $request->video);
            }

            $response = $client->request('POST', env('API_URL') . '/banner/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'banner' => 'video',
                    'path' => $path,
                    'currentBanner' => $request->input('currentBanner')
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

    public function uploadImages(Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if($request->hasFile('image'))
            {
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }

                $images = $request->file('image');
                $imagePath = [];
                $ctr = 0;
                foreach($images as $image)
                {
                    // $imagePath[$ctr] = $image->store('banners', 'public');
                    $imagePath[$ctr] = Storage::disk('s3')->put('banners', $image);
                    $ctr++;
                }
            }

            $response = $client->request('POST', env('API_URL') . '/banner/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'banner' => 'image',
                    'path' => $imagePath,
                    'currentBanner' => $request->input('currentBanner')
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

    public function setBanner(Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('PUT', env('API_URL') . '/banner/set',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'banner' => $request->input('banner'),
                    'id' => $request->input('id'),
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
}
