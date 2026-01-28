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

            // Fetch generic banner list from API
            $response = $client->request('GET', config('app.url') . '/api/banner', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $rawBanners = json_decode($response->getBody()->getContents(), true);

            // Group the banners by group_id on the PHP side for display
            $bannerGroups = [];
            foreach ($rawBanners['banners'] as $banner) {
                // If group_id is null, treat them as legacy individual banners or skip
                $gid = $banner['group_id'] ?? 'legacy_' . $banner['id'];

                if (!isset($bannerGroups[$gid])) {
                    $bannerGroups[$gid] = [
                        'group_id' => $gid,
                        'title' => $banner['title'],
                        'description' => $banner['description'],
                        'files' => [],
                        'pages' => [],
                        'status' => $banner['status'],
                        'created_at' => $banner['created_at']
                    ];
                }

                // Add unique pages
                if (!in_array($banner['page'], $bannerGroups[$gid]['pages'])) {
                    $bannerGroups[$gid]['pages'][] = $banner['page'];
                }

                // Add unique files (prevent dupes if multiple pages share same file path in rows)
                $fileKey = $banner['path'];
                $exists = false;
                foreach ($bannerGroups[$gid]['files'] as $f) {
                    if ($f['path'] === $banner['path']) {
                        $exists = true;
                        break;
                    }
                }
                if (!$exists) {
                    $bannerGroups[$gid]['files'][] = [
                        'type' => $banner['banner'], // 'image' or 'video'
                        'path' => $banner['path']
                    ];
                }
            }

            return view('settings.banner.index', [
                'pageType' => 'withHeader',
                'bannerGroups' => $bannerGroups,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create()
    {
        return view('settings.banner.create', [
            'pageType' => 'withHeader'
        ]);
    }

    public function store(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            // Validation
            $validator = Validator::make($request->all(), [
                'pages' => 'required|array|min:1',
                'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                'video' => 'max:6144',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withInput()->with([
                    'response' => ['errors' => [$validator->messages()->all()], 'message' => 'Error'],
                    'pageType' => 'withHeader',
                ]);
            }

            // Ensure banners directory exists
            $disk = StorageSetting::getDefaultDisk();
            $diskDriver = Storage::disk($disk);
            if (!$diskDriver->exists('banners')) {
                $diskDriver->makeDirectory('banners');
            }

            $uploadedFiles = [];

            // Process Images
            if ($request->hasFile('image')) {
                $images = $request->file('image');
                $ctr = 0;
                foreach ($images as $image) {
                    $fileName = 'banner_image_' . time() . '_' . $ctr . '.' . $image->getClientOriginalExtension();
                    $filePath = 'banners/' . $fileName;

                    try {
                        $img = Image::read($image);
                        $encodedImage = $img->encodeByExtension($image->getClientOriginalExtension(), quality: 90);
                        $storedPath = StorageService::storeToMultipleDisk($filePath, $encodedImage);

                        if ($storedPath) {
                            $uploadedFiles[] = [
                                'type' => 'image',
                                'path' => $storedPath
                            ];
                        }
                    } catch (\Exception $e) {
                        \Log::error('Image upload exception: ' . $e->getMessage());
                    }
                    $ctr++;
                }
            }

            // Process Video
            if ($request->hasFile('video')) {
                $file = $request->file('video');
                $fileName = 'banner_video_' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = 'banners/' . $fileName;
                $fileContent = file_get_contents($file->getRealPath());
                $path = StorageService::storeToMultipleDisk($filePath, $fileContent);

                if ($path) {
                    $uploadedFiles[] = [
                        'type' => 'video',
                        'path' => $path
                    ];
                }
            }

            if (empty($uploadedFiles)) {
                return redirect()->back()->withInput()->with([
                    'response' => ['errors' => ['No files were successfully uploaded.'], 'message' => 'Error'],
                    'pageType' => 'withHeader',
                ]);
            }

            // Send to API
            $response = $client->request('POST', config('app.url') . '/api/banner/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'files' => $uploadedFiles,
                    'pages' => $request->input('pages'),
                    'title' => $request->input('title'),
                    'description' => $request->input('description'),
                    'btn_text' => $request->input('btn_text'),
                    'redirect_url' => $request->input('redirect_url'),
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->route('banners.index')->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    // Future placeholders for edit/update/delete as they require heavy backend refactoring too
    public function edit($groupId)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url') . '/api/banner/get/' . $groupId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            return view('settings.banner.edit', [
                'pageType' => 'withHeader',
                'group' => $data['group']
            ]);
        } catch (ClientException $e) {
            return redirect()->route('banners.index')->with([
                'response' => ['message' => 'Error', 'errors' => ['Failed to fetch banner details']],
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function update(Request $request, $groupId)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            // Validation (files are optional on update)
            $validator = Validator::make($request->all(), [
                'pages' => 'required|array|min:1',
                'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                'video' => 'max:6144',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withInput()->with([
                    'response' => ['errors' => [$validator->messages()->all()], 'message' => 'Error'],
                    'pageType' => 'withHeader',
                ]);
            }

            // Upload new files if present
            $uploadedFiles = [];

            // Ensure banners directory exists
            $disk = StorageSetting::getDefaultDisk();
            $diskDriver = Storage::disk($disk);
            if (!$diskDriver->exists('banners')) {
                $diskDriver->makeDirectory('banners');
            }

            // Process New Images
            if ($request->hasFile('image')) {
                $images = $request->file('image');
                $ctr = 0;
                foreach ($images as $image) {
                    $fileName = 'banner_image_' . time() . '_' . $ctr . '.' . $image->getClientOriginalExtension();
                    $filePath = 'banners/' . $fileName;

                    try {
                        $img = Image::read($image);
                        $encodedImage = $img->encodeByExtension($image->getClientOriginalExtension(), quality: 90);
                        $storedPath = StorageService::storeToMultipleDisk($filePath, $encodedImage);

                        if ($storedPath) {
                            $uploadedFiles[] = [
                                'type' => 'image',
                                'path' => $storedPath
                            ];
                        }
                    } catch (\Exception $e) {
                        \Log::error('Image upload exception: ' . $e->getMessage());
                    }
                    $ctr++;
                }
            }

            // Process New Video
            if ($request->hasFile('video')) {
                $file = $request->file('video');
                $fileName = 'banner_video_' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = 'banners/' . $fileName;
                $fileContent = file_get_contents($file->getRealPath());
                $path = StorageService::storeToMultipleDisk($filePath, $fileContent);

                if ($path) {
                    $uploadedFiles[] = [
                        'type' => 'video',
                        'path' => $path
                    ];
                }
            }

            // Send update request to API
            $response = $client->request('POST', config('app.url') . '/api/banner/update/' . $groupId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'files' => $uploadedFiles, // Only new files
                    'pages' => $request->input('pages'),
                    'title' => $request->input('title'),
                    'description' => $request->input('description'),
                    'btn_text' => $request->input('btn_text'),
                    'redirect_url' => $request->input('redirect_url'),
                ],
            ]);

            $responseBody = json_decode($response->getBody()->getContents(), true);

            return redirect()->route('banners.index')->with([
                'response' => $responseBody,
                'pageType' => 'withHeader',
            ]);
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $responseBodyAsString = $response->getBody()->getContents();
            $responseBody = json_decode($responseBodyAsString, true);
            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Error', 'errors' => [$responseBody['error'] ?? $e->getMessage()]],
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function delete($groupId)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('DELETE', config('app.url') . '/api/banner/delete/' . $groupId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $responseBody = json_decode($response->getBody()->getContents(), true);

            return redirect()->route('banners.index')->with([
                'response' => ['message' => $responseBody['message'] ?? 'Banner Group Deleted'],
                'pageType' => 'withHeader',
            ]);
        } catch (ClientException $e) {
            // Extract error from response if possible
            $response = $e->getResponse();
            $responseBodyAsString = $response->getBody()->getContents();
            $responseBody = json_decode($responseBodyAsString, true);
            return redirect()->route('banners.index')->with([
                'response' => ['message' => 'Error', 'errors' => [$responseBody['error'] ?? $e->getMessage()]],
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function toggle($groupId)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('PATCH', config('app.url') . '/api/banner/toggle/' . $groupId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $responseBody = json_decode($response->getBody()->getContents(), true);

            return redirect()->route('banners.index')->with([
                'response' => ['message' => $responseBody['message'] ?? 'Banner Status Toggled'],
                'pageType' => 'withHeader',
            ]);
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $responseBodyAsString = $response->getBody()->getContents();
            $responseBody = json_decode($responseBodyAsString, true);
            return redirect()->route('banners.index')->with([
                'response' => ['message' => 'Error', 'errors' => [$responseBody['error'] ?? $e->getMessage()]],
                'pageType' => 'withHeader',
            ]);
        }
    }
}
