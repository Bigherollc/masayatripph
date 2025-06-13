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

            return response()->json(['message' => 'success', 'discountRates' => $discountRates], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getActiveDiscountRates(Request $request, $hotelId)
    {
        try {
            $startDate = date('Y-m-d', strtotime($request->input('startDate')));
            $endDate = date('Y-m-d', strtotime($request->get('endDate')));
            $discountRates = RoomDiscountRate::where(function ($query) use ($startDate, $hotelId) {
                $query->where('validFrom', '<=', $startDate)
                    ->where('validUntil', '>=', $startDate)
                    ->where('hotelId', $hotelId)->where('status', 1);
            })
                ->orWhere(function ($query) use ($endDate, $hotelId) {
                    $query->where('validFrom', '<=', $endDate)
                        ->where('validUntil', '>=', $endDate)
                        ->where('hotelId', $hotelId)->where('status', 1);
                })
                ->orWhere(function ($query) use ($startDate, $endDate, $hotelId) {
                    $query->where('validFrom', '>=', $startDate)
                        ->where('validUntil', '<=', $endDate)
                        ->where('hotelId', $hotelId)->where('status', 1);
                })
                ->get();

            return response()->json(['message' => 'success', 'discountRates' => $discountRates], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeDiscountRate(RoomDiscountRateRequest $request)
    {
        try {
            $discountRate = RoomDiscountRate::create([
                'discountName' => $request->input('discountName'),
                'description' => $request->input('description'),
                'rate' => $request->input('rate'),
                'validFrom' => $request->input('validFrom'),
                'validUntil' => $request->input('validUntil'),
                'hotelId' => $request->input('hotelId'),
                'status' => 1,
            ]);

            $discountRate->save();            

            return response()->json(['message' => 'Discount Rate Plan Created!'], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getDiscountRate($id)
    {
        try {
            $discountRate = RoomDiscountRate::find($id);

            return response()->json(['message' => 'success', 'discountRate' => $discountRate], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateDiscountRate(RoomDiscountRateRequest $request, $id)
    {
        try {
            $discountRate = RoomDiscountRate::find($id);
            $discountRate->discountName = $request->input('discountName');
            $discountRate->description = $request->input('description');
            $discountRate->rate = $request->input('rate');
            $discountRate->validFrom = $request->input('validFrom');
            $discountRate->validUntil = $request->input('validUntil');
            // $discountRate->hotelId = $request->input('hotelId');
            $discountRate->status = $request->input('status');

            $discountRate->save();            

            return response()->json(['message' => 'Discount Rate Plan Updated!'], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteDiscountRate($id)
    {
        try {
            $discountRate = RoomDiscountRate::find($id);

            $discountRate->delete();

            return response()->json(['message' => 'Discount Rate Deleted!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateDiscountRate($id)
    {
        try {
            $discountRate = RoomDiscountRate::find($id);
            $discountRate->status = 1;
            $discountRate->save();            

            return response()->json(['message' => 'Discount Rate Activated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateDiscountRate($id)
    {
        try {
            $discountRate = RoomDiscountRate::find($id);
            $discountRate->status = 0;
            $discountRate->save();

            return response()->json(['message' => 'Discount Rate Deactivated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
