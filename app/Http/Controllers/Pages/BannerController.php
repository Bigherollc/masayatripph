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
            if ($request->hasFile('image')) {
                // Validate the image files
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

                // Upload each image to S3 and store their paths
                $imagePaths = [];
                foreach ($request->file('image') as $image) {
                    $path = Storage::disk('s3')->put('banners', $image);
                    $imagePaths[] = $path;
                }

                // Remove 'image' banners with status 2
                Banner::where('banner', 'image')->where('status', 2)->delete();

                // Determine the status for the uploaded images
                $status = ($request->input('currentBanner') == 'image') ? 1 : 2;

                // Update current image banners to status 2 if new banner is set as current
                if ($status == 1) {
                    Banner::where('banner', 'image')
                        ->where('status', 1)
                        ->update(['status' => 2]);
                }

                // Create banner records for each uploaded image
                foreach ($imagePaths as $path) {
                    Banner::create([
                        'banner' => 'image',
                        'path' => $path,
                        'status' => $status,
                    ]);
                }

                // Log actions
                $this->saveAction(Auth::id(), 'Add Banner', 'Added Images in Banners');

                // Redirect with success response
                return redirect()->back()->with([
                    'response' => ['message' => 'Images Uploaded Successfully!'],
                    'pageType' => 'withHeader',
                ]);
            } else {
                // Redirect back if no images are uploaded
                return redirect()->back()->with([
                    'response' => ['errors' => ['No images were uploaded!'], 'message' => 'Error'],
                    'pageType' => 'withHeader',
                ]);
            }
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }

    }

    public function setBanner(Request $request)
    {
        try {
            // Set current banners with 'status 2' to inactive ('status 0')
            Banner::where('status', 2)
                ->where('banner', $request->input('banner'))
                ->update(['status' => 0]);

            // Set the currently active banner ('status 1') to 'status 2'
            Banner::where('status', 1)
                ->where('banner', $request->input('banner'))
                ->update(['status' => 2]);

            // Set the provided banners' IDs to active ('status 1')
            foreach ($request->input('id') as $id) {
                Banner::where('id', $id)->update(['status' => 1]);
            }

            // Log the action
            $this->saveAction(Auth::id(), 'Set Banner', 'Set Banner');

            // Redirect with a success response
            return redirect()->back()->with([
                'response' => ['message' => 'Banner has been set!'],
                'pageType' => 'withHeader',
            ]);

        } catch (\Exception $e) {
            // Handle exceptions and rethrow if needed
            throw new \Exception($e->getMessage());
        }

    }
}
