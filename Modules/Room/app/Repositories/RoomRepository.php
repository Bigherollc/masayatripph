<?php

namespace Modules\Room\Repositories;

use App\Models\Room;
use App\Models\RatePlan;
use App\Models\RoomDiscountRate;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomRepository
{
    public function fetchAllHotelRoomType($id)
    {
        try {
            $roomTypes = RoomType::with('hotel')->with('room')->with('roomImage')->where('hotelId', $id)->get();

            return $roomTypes;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotelRoomDiscountRates($hotelId)
    {
        try {
            $discountRates = RoomDiscountRate::where('hotelId', $hotelId)->get();

            return $discountRates;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getActiveDiscountRates($hotelId, Request $request)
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

            return $discountRates;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotelRoomActionHistory($id, Request $request)
    {
        try {
            $startDate = date('Y-m-d', strtotime($request->get('startDate')));
            $endDate = date('Y-m-d', strtotime($request->get('endDate')));

            $actionHistories = Room::where('hotelId', $id)->where('date', '>=', $startDate)
                ->where('date', '<=', $endDate)
                ->where('sellingPrice', '>', 0)
                ->with('roomType')
                ->orderBy('date', 'ASC');

            if ($request->input('ratePlanId') > 0) {
                $actionHistories = $actionHistories->where('ratePlanId', $request->input('ratePlanId'));
            } else {
                $hotelDefaultRatePlan = RatePlan::whereHas('inclusion')->where('hotelId', $id)->where('status', 1)->first();
                if ($hotelDefaultRatePlan != null) {
                    $actionHistories = $actionHistories->where('ratePlanId', $hotelDefaultRatePlan->id);
                }
            }

            $actionHistories = $actionHistories->get();

            return $actionHistories;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchActiveRatePlans($hotelId, Request $request)
    {
        try {
            // $startDate = date('Y-m-d', strtotime($request->input('startDate')));
            // $endDate = date('Y-m-d', strtotime($request->input('endDate')));
            $ratePlans = RatePlan::with('inclusion.amenity')
                ->with('room.ratePlan')
                ->whereHas('inclusion')
                ->where('hotelId', $hotelId)
                ->where('status', 1)
                ->where(function ($query) {
                    $query->orWhere('validFrom', '>=', date('Y-m-d'))
                        ->orWhere('validUntil', '>=', date('Y-m-d'));
                })
                // ->where('validFrom', '>=', date('Y-m-d'))
                // ->where('validUntil', '>=', date('Y-m-d'))
                // ->where(function ($query) use ($startDate, $hotelId){
                //     $query->where('validFrom', '<=', $startDate)
                //         ->where('validUntil', '>=', $startDate)
                //         ->where('hotelId', $hotelId)
                //         ->where('status', 1);
                // })
                // ->orWhere(function  ($query) use ($endDate, $hotelId){
                //     $query->where('validFrom', '<=', $endDate)
                //     ->where('validUntil', '>=', $endDate)
                //     ->where('hotelId', $hotelId)
                //     ->where('status', 1);
                // })
                // ->orWhere(function  ($query) use ($startDate, $endDate, $hotelId){
                //     $query->where('validFrom', '>=', $startDate)
                //     ->where('validUntil', '<=', $endDate)
                //     ->where('hotelId', $hotelId)
                //     ->where('status', 1);
                // })
                ->orderBy('id', 'ASC')
                ->get();

            return $ratePlans;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
