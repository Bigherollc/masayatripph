<?php

namespace App\Http\Controllers;

use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use App\Models\HotelFacility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function fetchAllFacilities()
    {
        try {
            $facilities = Facility::with('category')->get();

            return response()->json(['message' => 'success', 'facilities' => $facilities],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeFacility(FacilityRequest $request)
    {
        try {
            $facility = new Facility([
                'categoryId' => $request->input('categoryId'),
                'facility' => $request->input('facility'),
            ]);
            
            $facility->save();

            return response()->json(['message' => 'Facility Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getFacility($id)
    {
        try {
            $facility = Facility::find($id);

            return response()->json(['message' => 'success', 'facility' => $facility],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateFacility(FacilityRequest $request, $id)
    {
        try {
            $facility = Facility::find($id);
            $facility->categoryId = $request->input('categoryId');
            $facility->facility = $request->input('facility');
            $facility->save();

            return response()->json(['message' => 'Facility Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteFacility($id)
    {
        try {
            $facility = Facility::find($id);
            $hotelFacility = HotelFacility::where('facilityId', $id)->first();
            if($hotelFacility)
            {   
                $hotelFacility->delete();
            }

            $facility->delete();
            return response()->json(['message' => 'Facility Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
