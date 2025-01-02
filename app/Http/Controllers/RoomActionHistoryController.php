<?php

namespace App\Http\Controllers;

use App\Models\RatePlan;
use App\Models\Room;
use App\Models\RoomActionHistory;
use Illuminate\Http\Request;

class RoomActionHistoryController extends Controller
{
    public function fetchRoomActionHistories(Request $request)
    {
        try {
            $actionHistories = RoomActionHistory::with('user')->with('room.roomType')->with('hotel');

            if($request->input('userId') > 0)
            {
                $actionHistories->where('userId', $request->input('userId'));
            }

            if($request->input('hotelId') > 0)
            {
                $actionHistories->where('hotelId', $request->input('hotelId'));
            }

            if($request->input('search') == 1)
            {
                $actionHistories->where('created_at', '>=', date('Y-m-d', strtotime($request->input('startDate'))))->where('created_at', '<=', date('Y-m-d', strtotime($request->input('endDate'))));
            }

            $actionHistories = $actionHistories->get();


            return response()->json(['message' => 'success', 'actionHistories' => $actionHistories],200);
        }
        catch (\Exception $e) {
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

            if($request->input('ratePlanId') > 0)
            {
                $actionHistories = $actionHistories->where('ratePlanId', $request->input('ratePlanId'));
            }
            else
            {
                $hotelDefaultRatePlan = RatePlan::whereHas('inclusion')->where('hotelId', $id)->where('status', 1)->first();
                if($hotelDefaultRatePlan != null)
                {
                    $actionHistories = $actionHistories->where('ratePlanId', $hotelDefaultRatePlan->id);
                }
            }

            $actionHistories = $actionHistories->get();

            return response()->json(['message' => 'success', 'actionHistories' => $actionHistories],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
