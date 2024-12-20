<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomDiscountRateRequest;
use App\Models\ActionHistory;
use App\Models\RoomDiscountRate;
use Illuminate\Http\Request;

class RoomDiscountRateController extends Controller
{
    public function fetchHotelRoomDiscountRates($hotelId)
    {
        try {
            $discountRates = RoomDiscountRate::where('hotelId', $hotelId)->get();

            return response()->json(['message' => 'success', 'discountRates' => $discountRates],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getActiveDiscountRates(Request $request, $hotelId)
    {
        try {
            $startDate = date('Y-m-d', strtotime($request->post('startDate')));
            $endDate = date('Y-m-d', strtotime($request->get('endDate')));
            $discountRates = RoomDiscountRate::where(function ($query) use ($startDate, $endDate, $hotelId){
                                $query->where('validFrom', '<=', $startDate)
                                    ->where('validUntil', '>=', $startDate)
                                    ->where('hotelId', $hotelId)->where('status', 1);
                                })
                                ->orWhere(function  ($query) use ($startDate, $endDate, $hotelId){
                                    $query->where('validFrom', '<=', $endDate)
                                    ->where('validUntil', '>=', $endDate)
                                    ->where('hotelId', $hotelId)->where('status', 1);    
                                })
                                ->orWhere(function  ($query) use ($startDate, $endDate, $hotelId){
                                    $query->where('validFrom', '>=', $startDate)
                                    ->where('validUntil', '<=', $endDate)
                                    ->where('hotelId', $hotelId)->where('status', 1);    
                                })
                                ->get();
            return response()->json(['message' => 'success', 'discountRates' => $discountRates],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeDiscountRate(RoomDiscountRateRequest $request)
    {
        try {
            $discountRate = RoomDiscountRate::create([
                'discountName' => $request->post('discountName'),
                'description' => $request->post('description'),
                'rate' => $request->post('rate'),
                'validFrom' => $request->post('validFrom'),
                'validUntil' => $request->post('validUntil'),
                'hotelId' => $request->post('hotelId'),
                'status' => 1
            ]);

            $discountRate->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Room Discount Rate Plan",
                'description' => "Added " . $request->post('name') . " in Room Discount Rate Plan",
            ]);

        return response()->json(['message' => 'Discount Rate Plan Created!'],200);      

        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getDiscountRate($id)
    {
        try {
            $discountRate = RoomDiscountRate::find($id);
            return response()->json(['message' => 'success', 'discountRate' => $discountRate],200);      

        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateDiscountRate(RoomDiscountRateRequest $request, $id)
    {
        try {
            $discountRate = RoomDiscountRate::find($id);
            $discountRate->discountName = $request->post('discountName');
            $discountRate->description = $request->post('description');
            $discountRate->rate = $request->post('rate');
            $discountRate->validFrom = $request->post('validFrom');
            $discountRate->validUntil = $request->post('validUntil');
            // $discountRate->hotelId = $request->post('hotelId');
            $discountRate->status = $request->post('status');

            $discountRate->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update Room Discount Rate Plan",
                'description' => "Updated " . $request->post('name') . " in Room Discount Rate Plan",
            ]);

        return response()->json(['message' => 'Discount Rate Plan Updated!'],200);      

        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteDiscountRate($id)
    {
        try {
            $discountRate = RoomDiscountRate::find($id);
    
            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Delete Room Discount Rate Plan",
                'description' => "Deleted {$discountRate->name} in Room Discount Rate Plan",
            ]);
           
            $discountRate->delete();

            return response()->json(['message' => 'Discount Rate Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateDiscountRate($id)
    {
        try {
            $discountRate = RoomDiscountRate::find($id);
            $discountRate->status = 1;
            $discountRate->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Activate Room Discount Rate Plan",
                'description' => "Activated {$discountRate->name} in Room Discount Rate Plan",
            ]);

            return response()->json(['message' => 'Discount Rate Activated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateDiscountRate($id)
    {
        try {
            $discountRate = RoomDiscountRate::find($id);
            $discountRate->status = 0;
            $discountRate->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Deactivate Room Discount Rate Plan",
                'description' => "Deactivated {$discountRate->name} in Room Discount Rate Plan",
            ]);

            return response()->json(['message' => 'Discount Rate Deactivated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
