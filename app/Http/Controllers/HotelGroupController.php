<?php

namespace App\Http\Controllers;

use App\Http\Requests\HotelGroupRequest;
use App\Models\HotelGroup;
use Illuminate\Http\Request;

class HotelGroupController extends Controller
{
    public function fetchAllHotelGroups()
    {
        try {
            $hotelGroups = HotelGroup::get();

            return response()->json(['message' => 'success', 'hotelGroups' => $hotelGroups],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeHotelGroup(HotelGroupRequest $request)
    {
        try {
            $hotelGroup = new HotelGroup([
                'hotelGroup' => $request->input('hotelGroup'),
            ]);
            $hotelGroup->save();

            return response()->json(['message' => 'Hotel Group Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotelGroup($id)
    {
        try {
            $hotelGroup = HotelGroup::find($id);

            return response()->json(['message' => 'success', 'hotelGroup' => $hotelGroup],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateHotelGroup(HotelGroupRequest $request, $id)
    {
        try {
            $hotelGroup = HotelGroup::find($id);
            $hotelGroup->hotelGroup = $request->input('hotelGroup');
            $hotelGroup->save();

            return response()->json(['message' => 'Hotel Group Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteHotelGroup($id)
    {
        try {
            $hotelGroup = HotelGroup::with('hotel')->where('id', $id)->first();
            if(count($hotelGroup['hotel']) > 0)
            {
                return response()->json(['message' => 'Hotel Group could not be deleted!'],200);
            }
            else
            {
                $hotelGroup->delete();
                return response()->json(['message' => 'Hotel Group Deleted!'],200);
            }
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
