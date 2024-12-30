<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TravelAgency;
use App\Http\Requests\TravelAgencyRequest;
use App\Models\ActionHistory;

class TravelAgencyController extends Controller
{
    
    public function fetchAllTravelAgencies()
    {
        try {
            $travelAgencies = TravelAgency::get();

            return response()->json(['message' => 'success', 'travelAgencies' => $travelAgencies],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeTravelAgency(TravelAgencyRequest $request)
    {
        try {
            $travelAgency = new TravelAgency([
                'travelAgency' => $request->input('travelAgency'),
                'contactPerson' => $request->input('contactPerson'),
                'contactNumber' => $request->input('contactNumber'),
                'email' => $request->input('email'),
                'address' => $request->input('address'),
                'city' => $request->input('city'),
                'country' => $request->input('country'),
                'status' => 1,
            ]);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Travel Agency",
                'description' => "Added " . $request->input('travelAgency') . " in Travel Agency",
            ]);

            $travelAgency->save();
            return response()->json(['message' => 'Travel Agency Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getTravelAgency($id)
    {
        try {
            $travelAgency = TravelAgency::where('id', $id)->first();

            return response()->json(['message' => 'success', 'travelAgency' => $travelAgency],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function updateTravelAgency($id, TravelAgencyRequest $request)
    {
        try {
            $travelAgency = TravelAgency::find($id);
            $travelAgency->travelAgency = $request->travelAgency;
            $travelAgency->contactPerson = $request->contactPerson;
            $travelAgency->contactNumber = $request->contactNumber;
            $travelAgency->email = $request->email;
            $travelAgency->address = $request->address;
            $travelAgency->city = $request->city;
            $travelAgency->country = $request->country;
            $travelAgency->status = $request->status;
            $travelAgency->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update Travel Agency",
                'description' => "Updated " . $request->input('travelAgency') . " in Travel Agency",
            ]);

            return response()->json(['message' => 'Travel Agency Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteTravelAgency($id)
    {
        try {
            TravelAgency::find($id)->delete();

            return response()->json(['message' => 'Travel Agency Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
