<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\Banner;
use App\Traits\Actions;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BannerController extends Controller
{
    use Actions;

    public function index()
    {
        try {
            $banners = Banner::where('status', '!=', 0)->get();

            $isSetBannerVideo = 0;
            $isSetBannerImage = 0;
            foreach ($banners['banners'] as $banner) {
                if ($banner['status'] == 1 && $banner['banner'] == 'video') {
                    $isSetBannerVideo = 1;
                }

                if ($banner['status'] == 1 && $banner['banner'] == 'image') {
                    $isSetBannerImage = 1;
                }
            }

            return view('settings.banner.index', [
                'pageType' => 'withHeader',
                'banners' => $banners,
                'isSetBannerVideo' => $isSetBannerVideo,
                'isSetBannerImage' => $isSetBannerImage,

            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function uploadVideo(Request $request)
    {
        try {
            if ($request->hasFile('video')) {
                // Validate the video file
                $validator = Validator::make($request->all(), [
                    'video' => 'max:6144',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];

                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }

                // Store the video to S3
                $path = Storage::disk('s3')->put('banners', $request->video);
            }

            // Remove existing options for 'video' banners
            Banner::where('banner', 'video')->where('status', 2)->delete();

            // Determine the status for the new banner
            $status = ($request->input('currentBanner') == 'video') ? 1 : 2;

            /// Update current banner status if needed
            if ($status == 1) {
                Banner::where('banner', 'video')
                    ->where('status', 1)
                    ->update(['status' => 2]);
            }

            // Create a new banner record
            Banner::create([
                'banner' => 'video',
                'path' => $path,
                'status' => $status,
            ]);

            // Record the action
            $this->saveAction(Auth::id(), 'Add Banner', 'Added a Video in Banners');

            // Redirect with a success response
            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Banner Uploaded!'],
                'pageType' => 'withHeader',
            ]);


        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function uploadImages(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if ($request->hasFile('image')) {
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];

                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }

                $images = $request->file('image');
                $imagePath = [];
                $ctr = 0;
                foreach ($images as $image) {
                    // $imagePath[$ctr] = $image->store('banners', 'public');
                    $imagePath[$ctr] = Storage::disk('s3')->put('banners', $image);
                    $ctr++;
                }
            }

            $response = $client->request('POST', config('app.url').'/api/banner/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'banner' => 'image',
                    'path' => $imagePath,
                    'currentBanner' => $request->input('currentBanner'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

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
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('PUT', config('app.url').'/api/banner/set', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'banner' => $request->input('banner'),
                    'id' => $request->input('id'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
