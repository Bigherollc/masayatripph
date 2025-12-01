<?php

namespace App\Http\Controllers;

use App\Models\ActionHistory;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function fetchAllBanners()
    {
        try {
            $banners = Banner::where('status', '!=', 0)->get();

            return response()->json(['message' => 'success', 'banners' => $banners], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeBanner(Request $request)
    {
        try {
            // Validate path is not empty
            $path = $request->input('path');
            if (empty($path)) {
                return response()->json(['error' => 'Banner path cannot be empty'], 400);
            }
            
            // delete options
            Banner::where('banner', $request->input('banner'))->where('status', 2)->delete();

            // change current banner
            if ($request->input('currentBanner') == $request->input('banner')) {
                $status = 1;
                Banner::where('banner', $request->input('banner'))
                    ->where('status', 1)
                    ->update(['status' => 2]);

            } else {
                $status = 2;
            }

            if ($request->input('banner') == 'image') {
                $paths = $request->input('path');
                if (!is_array($paths)) {
                    return response()->json(['error' => 'Image paths must be an array'], 400);
                }
                
                for ($i = 0; $i < count($paths); $i++) {
                    // Skip empty paths
                    if (empty($paths[$i])) {
                        continue;
                    }
                    
                    Banner::create([
                        'banner' => $request->input('banner'),
                        'path' => $paths[$i],
                        'status' => $status,
                    ]);
                }

                ActionHistory::create([
                    'userId' => auth()->id(),
                    'action' => 'Add Banner',
                    'description' => 'Added an Image in Banners',
                ]);
            } else {
                // For video, ensure path is a string and not empty
                if (!is_string($path)) {
                    return response()->json(['error' => 'Video path must be a string'], 400);
                }
                
                Banner::create([
                    'banner' => $request->input('banner'),
                    'path' => $path,
                    'status' => $status,
                ]);

                ActionHistory::create([
                    'userId' => auth()->id(),
                    'action' => 'Add Banner',
                    'description' => 'Added an Video in Banners',
                ]);
            }

            return response()->json(['message' => 'Banner Uploaded!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function setBanner(Request $request)
    {
        try {
            Banner::where('status', 2)->where('banner', $request->input('banner'))->update(['status' => 0]); // option to inactive
            Banner::where('status', 1)->where('banner', $request->input('banner'))->update(['status' => 2]); // previous banner to option
            for ($i = 0; $i < count($request->input('id')); $i++) {
                Banner::where('id', $request->input('id')[$i])->update(['status' => 1]);
            }

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Set Banner',
                'description' => 'Set Banner',
            ]);

            return response()->json(['message' => 'Banner has been set!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getActiveBanner(Request $request)
    {
        try {
            $banners = Banner::where('status', 1)->get();
            if ($request->wantsJson()) {
                return response()->json(['message' => 'success', 'banners' => $banners], 200);
            } else {
                return $banners;
            }

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
