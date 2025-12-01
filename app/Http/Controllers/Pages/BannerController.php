<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Services\StorageService;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Modules\StorageSetting\Models\StorageSetting;

class BannerController extends Controller
{
    public function index()
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/banner', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $banners = json_decode($response->getBody()->getContents(), true);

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
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $path = null;
            if ($request->hasFile('video')) {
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
                
                // Ensure banners directory exists
                $disk = StorageSetting::getDefaultDisk();
                $diskDriver = Storage::disk($disk);
                
                if (!$diskDriver->exists('banners')) {
                    $diskDriver->makeDirectory('banners');
                }
                
                // Store video using StorageService
                $file = $request->file('video');
                $fileName = 'banner_video_' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = 'banners/' . $fileName;
                
                // Read file content and store using StorageService
                $fileContent = file_get_contents($file->getRealPath());
                $path = StorageService::storeToMultipleDisk($filePath, $fileContent);
                
                if (!$path) {
                    \Log::error('Video upload failed', [
                        'disk' => $disk,
                        'fileName' => $fileName,
                        'error' => 'StorageService returned false'
                    ]);
                    
                    return redirect()->back()->withInput()->with([
                        'response' => ['errors' => ['Failed to upload video. Please check storage permissions.'], 'message' => 'Error'],
                        'pageType' => 'withHeader',
                    ]);
                }
                
                \Log::info('Video uploaded successfully', [
                    'path' => $path, 
                    'disk' => $disk,
                    'file_size' => strlen($fileContent),
                    'exists' => $diskDriver->exists($path)
                ]);
            }
            
            // Validate that path was successfully generated
            if (empty($path)) {
                \Log::error('Video path is empty after upload attempt');
                return redirect()->back()->withInput()->with([
                    'response' => ['errors' => ['Failed to upload video. The file path could not be generated.'], 'message' => 'Error'],
                    'pageType' => 'withHeader',
                ]);
            }

            $response = $client->request('POST', config('app.url').'/api/banner/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'banner' => 'video',
                    'path' => $path,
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

    public function uploadImages(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $imagePath = [];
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

                // Ensure banners directory exists
                $disk = StorageSetting::getDefaultDisk();
                $diskDriver = Storage::disk($disk);
                
                if (!$diskDriver->exists('banners')) {
                    $diskDriver->makeDirectory('banners');
                }
                
                $images = $request->file('image');
                $ctr = 0;
                
                foreach ($images as $image) {
                    $fileName = 'banner_image_' . time() . '_' . $ctr . '.' . $image->getClientOriginalExtension();
                    $filePath = 'banners/' . $fileName;
                    
                    try {
                        // For images, use Intervention Image to encode and then store
                        $img = Image::read($image);
                        $encodedImage = $img->encodeByExtension($image->getClientOriginalExtension(), quality: 90);
                        
                        // Store using StorageService
                        $storedPath = StorageService::storeToMultipleDisk($filePath, $encodedImage);
                        
                        if ($storedPath) {
                            $imagePath[$ctr] = $storedPath;
                            \Log::info('Image stored successfully', [
                                'path' => $storedPath,
                                'index' => $ctr,
                                'size' => strlen($encodedImage)
                            ]);
                        } else {
                            \Log::error('Image upload failed - StorageService returned empty', [
                                'disk' => $disk,
                                'fileName' => $fileName,
                                'index' => $ctr
                            ]);
                        }
                    } catch (\Exception $e) {
                        \Log::error('Image upload exception', [
                            'disk' => $disk,
                            'fileName' => $fileName,
                            'index' => $ctr,
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString()
                        ]);
                    }
                    
                    $ctr++;
                }
                
                if (empty($imagePath)) {
                    return redirect()->back()->withInput()->with([
                        'response' => ['errors' => ['Failed to upload images. Please check storage permissions and try again.'], 'message' => 'Error'],
                        'pageType' => 'withHeader',
                    ]);
                }
                
                \Log::info('Images upload completed', [
                    'paths' => $imagePath, 
                    'disk' => $disk,
                    'count' => count($imagePath),
                    'total_attempted' => $ctr
                ]);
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
