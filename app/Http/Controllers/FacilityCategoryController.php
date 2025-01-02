<?php

namespace App\Http\Controllers;

use App\Models\ActionHistory;
use App\Models\FacilityCategory;
use Illuminate\Http\Request;

class FacilityCategoryController extends Controller
{
    public function fetchAllFacilityCategories()
    {
        try {
            $categories = FacilityCategory::all();

            return response()->json(['message' => 'success', 'categories' => $categories],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeFacilityCategory(Request $request)
    {
        try {
            $category = new FacilityCategory([
                'icon' => $request->input('icon'),
                'category' => $request->input('category'),
            ]);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Facility Category",
                'description' => "Added " . $request->input('category') . "  in Facility Categories",
            ]);
            
            $category->save();

            return response()->json(['message' => 'Facility Category Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getFacilityCategory($id)
    {
        try {
            $category = FacilityCategory::find($id);

            return response()->json(['message' => 'success', 'category' => $category],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateFacilityCategory(Request $request, $id)
    {
        try {
            $category = FacilityCategory::find($id);
            $category->icon = $request->input('icon');
            $category->category = $request->input('category');
            $category->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update Facility Category",
                'description' => "Updated " . $request->input('category') . "  in Facility Categories",
            ]);

            return response()->json(['message' => 'Facility Category Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
