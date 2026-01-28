<?php

namespace App\Http\Controllers;

use App\Models\ActionHistory;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    public function storeGroup(Request $request)
    {
        try {
            $files = $request->input('files');
            if (empty($files) || !is_array($files)) {
                return response()->json(['error' => 'No files provided'], 400);
            }

            $pages = $request->input('pages');
            if (empty($pages) || !is_array($pages)) {
                return response()->json(['error' => 'No pages selected'], 400);
            }

            $groupId = \Illuminate\Support\Str::uuid();
            $status = 2; // Default to inactive/option

            foreach ($pages as $page) {
                // Delete existing options for this page (optional cleanup)
                // Banner::where('page', $page)->where('status', 2)->delete(); 
                // Commented out to allow accumulating options

                foreach ($files as $file) {
                    Banner::create([
                        'banner' => $file['type'],
                        'path' => $file['path'],
                        'status' => $status,
                        'group_id' => $groupId,
                        'page' => $page,
                        'title' => $request->input('title'),
                        'description' => $request->input('description'),
                        'btn_text' => $request->input('btn_text'),
                        'redirect_url' => $request->input('redirect_url'),
                    ]);
                }
            }

            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => 'Add Banner Group',
                'description' => 'Added a Banner Group for pages: ' . implode(', ', $pages),
            ]);

            return response()->json(['message' => 'Banner Group Uploaded!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function setBanner(Request $request)
    {
        try {
            $ids = $request->input('id');
            if (!empty($ids) && count($ids) > 0) {
                $firstBanner = Banner::find($ids[0]);
                if ($firstBanner) {
                    $page = $firstBanner->page;

                    Banner::where('status', 2)
                        ->where('banner', $request->input('banner'))
                        ->where('page', $page)
                        ->update(['status' => 0]); // option to inactive

                    Banner::where('status', 1)
                        ->where('banner', $request->input('banner'))
                        ->where('page', $page)
                        ->update(['status' => 2]); // previous banner to option

                    for ($i = 0; $i < count($ids); $i++) {
                        Banner::where('id', $ids[$i])->update(['status' => 1]);
                    }
                }
            }

            ActionHistory::create([
                'userId' => Auth::id(),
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
            $query = Banner::where('status', 1);

            if ($request->has('page')) {
                $page = $request->input('page');
                $query->where(function ($q) use ($page) {
                    $q->where('page', $page)
                        ->orWhere('page', 'all');
                });
            }

            $banners = $query->get();
            if ($request->wantsJson()) {
                return response()->json(['message' => 'success', 'banners' => $banners], 200);
            } else {
                return $banners;
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteGroup($groupId)
    {
        try {
            if (str_starts_with($groupId, 'legacy_')) {
                $id = str_replace('legacy_', '', $groupId);
                $banners = Banner::where('id', $id)->get();
                if ($banners->isEmpty()) {
                    return response()->json(['error' => 'Banner not found'], 404);
                }
                Banner::where('id', $id)->delete();
            } else {
                $banners = Banner::where('group_id', $groupId)->get();

                if ($banners->isEmpty()) {
                    return response()->json(['error' => 'Banner group not found'], 404);
                }

                Banner::where('group_id', $groupId)->delete();
            }

            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => 'Delete Banner Group',
                'description' => 'Deleted Banner Group ID: ' . $groupId,
            ]);

            return response()->json(['message' => 'Banner Group Deleted Successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function getGroup($groupId)
    {
        try {
            if (str_starts_with($groupId, 'legacy_')) {
                $id = str_replace('legacy_', '', $groupId);
                $banners = Banner::where('id', $id)->get();
            } else {
                $banners = Banner::where('group_id', $groupId)->get();
            }

            if ($banners->isEmpty()) {
                return response()->json(['error' => 'Banner group not found'], 404);
            }

            // Aggregate data for edit form
            $groupData = [
                'group_id' => $groupId,
                'title' => $banners->first()->title,
                'description' => $banners->first()->description,
                'btn_text' => $banners->first()->btn_text,
                'redirect_url' => $banners->first()->redirect_url,
                'pages' => $banners->pluck('page')->unique()->values()->all(),
                'files' => $banners->map(function ($b) {
                    return [
                        'id' => $b->id,
                        'type' => $b->banner,
                        'path' => $b->path,
                    ];
                })->unique('path')->values()->all()
            ];

            return response()->json(['message' => 'success', 'group' => $groupData], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateGroup(Request $request, $groupId)
    {
        try {
            // Check if group exists
            if (str_starts_with($groupId, 'legacy_')) {
                // For legacy, convert to group if updating
                $id = str_replace('legacy_', '', $groupId);
                $existing = Banner::where('id', $id)->get();
                $groupId = \Illuminate\Support\Str::uuid(); // Generate new group ID to upgrade it
            } else {
                $existing = Banner::where('group_id', $groupId)->get();
            }

            if ($existing->isEmpty()) {
                return response()->json(['error' => 'Banner group not found'], 404);
            }

            // Delete old records to recreate them with new data (simplest strategy for this schema)
            // But we must preserve the files if they are not being replaced.
            // Actually, the request will contain new files. Old files might need to be kept.

            // Refined strategy:
            // 1. Identify which existing IDs are being kept (if we implemented individual delete in edit)
            // 2. Add new files.
            // 3. Update metadata for ALL records in this group.
            // 4. Handle page changes (add/remove records).

            // simpler approach as per previous storeGroup: 
            // Wipe and Recreate is risky for file references if we delete physical files.
            // So we will soft-delete or just delete the DB rows but keep physical files?
            // "path" is passed for existing files? No, usually separate.

            // Let's go with: Update metadata for existing, Add new records for new files. 
            // Handle page changes is tricky because it multiplies records.

            // Simplest robust approach for this multi-row-per-file-per-page schema:
            // 1. Get all current file paths associated with this group [or legacy ID]
            // 2. Merge with new uploaded files.
            // 3. Delete ALL DB records for this group.
            // 4. Re-create DB records for (All Files) x (All Selected Pages).

            $currentFiles = $existing->map(function ($b) {
                return ['type' => $b->banner, 'path' => $b->path];
            })->unique('path')->values()->all();

            // Add new files
            $newFiles = $request->input('files', []);
            $allFiles = array_merge($currentFiles, $newFiles);

            // Delete old rows
            if (str_starts_with($request->route('groupId'), 'legacy_')) { // use original param
                Banner::where('id', str_replace('legacy_', '', $request->route('groupId')))->delete();
            } else {
                Banner::where('group_id', $groupId)->delete();
            }

            $pages = $request->input('pages');
            $status = 2; // Inactive by default on update, or keep previous? Let's reset to Inactive for safety or passed status.
            // Actually users prefer to keep status? Too complex for now, reset to 2.

            foreach ($pages as $page) {
                foreach ($allFiles as $file) {
                    Banner::create([
                        'banner' => $file['type'],
                        'path' => $file['path'],
                        'status' => $status,
                        'group_id' => $groupId,
                        'page' => $page,
                        'title' => $request->input('title'),
                        'description' => $request->input('description'),
                        'btn_text' => $request->input('btn_text'),
                        'redirect_url' => $request->input('redirect_url'),
                    ]);
                }
            }

            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => 'Update Banner Group',
                'description' => 'Updated Banner Group ID: ' . $groupId,
            ]);

            return response()->json(['message' => 'Banner Group Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function toggleGroupStatus($groupId)
    {
        try {
            if (str_starts_with($groupId, 'legacy_')) {
                $id = str_replace('legacy_', '', $groupId);
                $banner = Banner::find($id);
                if (!$banner) {
                    return response()->json(['error' => 'Banner not found'], 404);
                }

                // Toggle between 1 (Active) and 2 (Inactive)
                $newStatus = ($banner->status == 1) ? 2 : 1;
                $banner->update(['status' => $newStatus]);
            } else {
                $banners = Banner::where('group_id', $groupId)->get();
                if ($banners->isEmpty()) {
                    return response()->json(['error' => 'Banner group not found'], 404);
                }

                // Check if any in group is active, if so deactivate all. Else activate all.
                $isActive = $banners->contains('status', 1);
                $newStatus = $isActive ? 2 : 1;

                Banner::where('group_id', $groupId)->update(['status' => $newStatus]);
            }

            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => 'Toggle Banner Status',
                'description' => 'Toggled Banner Group ID: ' . $groupId,
            ]);

            return response()->json(['message' => 'Banner Status Updated Successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
