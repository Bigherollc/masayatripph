<?php

namespace App\Http\Controllers;

use App\Http\Requests\AmenityRequest;
use App\Models\ActionHistory;
use App\Models\Amenity;
use App\Models\RoomAmenity;
use Illuminate\Http\Request;

class AmenityController extends Controller
{
    public function fetchAllAmenities()
    {
        try {
            $amenities = Amenity::all();

            return response()->json(['message' => 'success', 'amenities' => $amenities],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeAmenity(AmenityRequest $request)
    {
        try {
            $amenity = new Amenity([
                'icon' => $request->input('icon'),
                'amenity' => $request->input('amenity'),
            ]);
            
            $amenity->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Amenity",
                'description' => "Added " . $request->input('amenity') . "  in Amenities",
            ]);

            return response()->json(['message' => 'Amenity Created!', 'amenity' => $amenity],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getAmenity($id)
    {
        try {
            $amenity = Amenity::find($id);

            return response()->json(['message' => 'success', 'amenity' => $amenity],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateAmenity(AmenityRequest $request, $id)
    {
        try {
            $amenity = Amenity::find($id);
            $amenity->icon = $request->input('icon');
            $amenity->amenity = $request->input('amenity');
            $amenity->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update Amenity",
                'description' => "Updated " . $request->input('amenity') . "  in Amenities",
            ]);

            return response()->json(['message' => 'Amenity Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteAmenity($id)
    {
        try {
            $amenity = Amenity::find($id);
            $roomAmenity = RoomAmenity::where('amenityId', $id)->first();
            if($roomAmenity)
            {   
                $roomAmenity->delete();
            }

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Delete Amenity",
                'description' => "Deleted " . $amenity->amenity . "  in Amenities",
            ]);

            $amenity->delete();
            return response()->json(['message' => 'Amenity Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
