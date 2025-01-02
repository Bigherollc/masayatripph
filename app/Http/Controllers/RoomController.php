<?php

namespace App\Http\Controllers;

use App\Models\ActionHistory;
use App\Models\Hotel;
use App\Models\RatePlan;
use App\Models\Room;
use App\Models\RoomActionHistory;
use App\Models\RoomDiscountRate;
use App\Models\RoomType;
use App\Http\Requests\RoomRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    public function fetchAllHotelRoom(Request $request, $id)
    {
        try {
            $rooms = Room::with('discountRate')->where('date', '>=', date('Y-m-d', strtotime($request->input('startDate'))))
                        ->where('date','<=', date('Y-m-d', strtotime($request->input('endDate'))))
                        ->where('hotelId', $id);

            if($request->input('ratePlanId') > 0)
            {
                $rooms = $rooms->with('ratePlan')->whereHas('ratePlan')->where('ratePlanId', $request->input('ratePlanId'));
            }
            else
            {
                $hotelDefaultRatePlan = RatePlan::whereHas('inclusion')->where('hotelId', $id)->whereDate('validUntil', '>=', date('Y-m-d'))->where('status', 1)->first();
                if($hotelDefaultRatePlan != null)
                {
                    $rooms = $rooms->with('ratePlan')->whereHas('ratePlan')->where('ratePlanId', $hotelDefaultRatePlan->id);
                }
            }

            $rooms = $rooms->get();
            // $ratePlanId = $request->input('ratePlanId') > 0 ? $request->input('ratePlanId') : $hotelDefaultRatePlan->id;
            
            return response()->json(['message' => 'success', 'rooms' => $rooms],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchAllHotelRoomsAvailable()
    {
        try {
            $rooms = Room::whereDate('date', '>', now())->whereHas('hotel', function($q) {
                $q->where('propertyTypeId', '=', 1);
            })->sum('availability');

            return response()->json(['message' => 'success', 'available' => $rooms],200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchAllHotelRoomsAvailableByHotel()
    {
        try {
            $availableRooms = Room::whereDate('date', '>=', now())->whereHas('ratePlan')
                    ->join('hotels', 'rooms.hotelId', '=', 'hotels.id')
                    ->groupBy('hotels.city')
                    ->selectRaw('sum(availability) as total, hotels.city')
                    ->orderBy('total', 'DESC')
                    ->pluck('total', 'hotels.city');

            return response()->json(['message' => 'success', 'availableRooms' => $availableRooms],200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchAllTourRoomsAvailable()
    {
        try {
            $rooms = Room::whereDate('date', '>', now())->whereHas('hotel', function($q) {
                $q->where('propertyTypeId', '=', 2);
            })->sum('availability');

            return response()->json(['message' => 'success', 'available' => $rooms],200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchAllTourRoomsAvailableByTour()
    {
        try {
            $rooms = Room::whereDate('date', '>', now())->whereHas('hotel', function($q) {
                $q->where('propertyTypeId', '=', 2);
            })->join('hotels', 'rooms.hotelId', '=', 'hotels.id')->groupBy('hotels.city')->selectRaw('sum(availability) as total, hotels.city')->pluck('total', 'hotels.city');

            return response()->json(['message' => 'success', 'available' => $rooms],200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeRoom(Request $request)
    {
        try {
            DB::beginTransaction();
            $discountRate = null;
            if($request->input('discountRateId') > 0)
            {
                $discountRate = RoomDiscountRate::find($request->input('discountRateId'));
            }

            foreach($request->input('roomTypes') as $roomType)
            {
                for ($currentDate = strtotime($request->input('startDate')); $currentDate <= strtotime($request->input('endDate')); $currentDate += (86400)) 
                {
                    
                    $date = date('Y-m-d', $currentDate);
                    if(in_array(date('D', strtotime($date)), $request->input('enabledDays')) == 1)
                    {
                        
                        $discountRateId = null;
                        if($discountRate)
                        {
                            if(strtotime($date) >= strtotime($discountRate->validFrom) && strtotime($date) <= strtotime($discountRate->validUntil))
                            {
                                $discountRateId = $discountRate->id;
                            }
                        }

                        $roomDetails = Room::where('roomTypeId', $roomType['roomTypeId'])
                                        ->where('date', $date)
                                        ->where('ratePlanId', $roomType['ratePlanId'])
                                        ->first();
                        $roomTypeDetails =  RoomType::find($roomType['roomTypeId']);
                        if($roomDetails)
                        {
                            $roomDetails->contractPrice = $roomType['contractPrice'];
                            $roomDetails->markupPercentage = $roomType['markupPercentage'];
                            $roomDetails->sellingPrice = $roomType['sellingPrice'];
                            $roomDetails->masayaPoints = $roomType['masayaPoints'];
                            $roomDetails->hotelId = $roomType['hotelId'];
                            $roomDetails->status = 1;
                            $roomDetails->discountRateId = $discountRateId;
                            $roomDetails->save();

                            RoomActionHistory::create([
                                'hotelId' => $roomTypeDetails->hotelId,
                                'roomId' => $roomDetails->id,
                                'userId' => auth()->id(), 
                                'action' => "Update Room",
                                'description' => "Update Rates",
                            ]);
                        }
                        else
                        {
                            $roomAvailability = Room::where('roomTypeId', $roomType['roomTypeId'])
                                            ->where('date', $date)
                                            ->latest()
                                            ->first();
                                            
                            $newRoom = Room::create([
                                'roomTypeId' => $roomType['roomTypeId'],
                                'ratePlanId' => $roomType['ratePlanId'], 
                                'date' => $date,
                                'contractPrice' => $roomType['contractPrice'],
                                'markupPercentage' => $roomType['markupPercentage'],
                                'sellingPrice' => $roomType['sellingPrice'],
                                'masayaPoints' => $roomType['masayaPoints'],
                                'status' => 1,
                                'hotelId' => $roomType['hotelId'],
                                'discountRateId' => $discountRateId,
                                'availability' => $roomAvailability != null ? $roomAvailability->availability : null, // if there is an existing room with the same date and type, 
                                                                                                                      // get their availability and save. Otherwise, keep this null
                            ]);
        
                            RoomActionHistory::create([
                                'hotelId' => $roomTypeDetails->hotelId,
                                'roomId' => $newRoom->id,
                                'userId' => auth()->id(), 
                                'action' => "Add Room",
                                'description' => "Add Room Rates",
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            return response()->json(['message' => 'Room Created!'],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeRoomAvailability(Request $request)
    {
        try {
            foreach($request->input('roomTypes') as $roomType)
            {
                for ($currentDate = strtotime($request->input('startDate')); $currentDate <= strtotime($request->input('endDate')); $currentDate += (86400)) 
                {
                    $date = date('Y-m-d', $currentDate);
                    $room = Room::where('roomTypeId', $roomType['roomTypeId'])
                            ->where('date', $date)
                            // ->where('sellingPrice', '>', 0)
                            // ->where('ratePlanId', $request->input('ratePlanId'))
                            ->update(['availability' => $roomType['availability']]);
                    // if ($room != null)
                    // {
                    //     $room->availability = $roomType['availability'];
                    //     $room->save();
                    // }

                    $roomDetails = Room::find($roomType['roomTypeId']);
                    RoomActionHistory::create([
                        'hotelId' => $roomDetails->hotelId,
                        'roomId' => $roomDetails->id,
                        'userId' => auth()->id(), 
                        'action' => "Update Room",
                        'description' => "Update Room Availability",
                    ]);
                }
            }

            return response()->json(['message' => 'Room Availability Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getRoom($roomId)
    {
        try {
            $room = Room::with(['hotel', 'roomType'])->where('id' , $roomId)->first();
            return response()->json(['message' => 'success', 'room' => $room],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateRoom(Request $request)
    {
        try {

            foreach($request->input('rooms') as $room)
            {
                $roomAvailability = Room::where('roomTypeId', $room['roomTypeId'])
                                ->where('date', $room['date'])
                                ->latest()
                                ->first();
            
                if($room['sellingPrice'] > 0){
                    Room::updateOrCreate(
                        [
                            'roomTypeId' => $room['roomTypeId'],
                            'date' => $room['date'],
                            'ratePlanId' => $room['ratePlanId']
                        ],
                        [
                            'roomTypeId' => $room['roomTypeId'],
                            'sellingPrice' => $room['sellingPrice'],
                            'date' => $room['date'],
                            'hotelId' => $request->input('hotelId'),
                            'ratePlanId' => $room['ratePlanId'],
                            'availability' => $roomAvailability != null ? $roomAvailability->availability : null,
                        ]
                    );
                }

                $roomDetails = Room::find($room['roomTypeId']);

                RoomActionHistory::create([
                    'hotelId' => $roomDetails->hotelId,
                    'roomId' => $roomDetails->id,
                    'userId' => auth()->id(), 
                    'action' => "Update Room",
                    'description' => "Update Room",
                ]);
            }

            return response()->json(['message' => 'Room Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateRoomAvailability(Request $request)
    {
        try {
            $ctr = 0;
            foreach($request->input('rooms') as $room)
            {
                Room::where('roomTypeId', $room['roomTypeId'])
                    ->where('date', $room['date'])
                    ->update(['availability' => $room['availability']]);
                    
                // Room::updateOrCreate(
                //     [
                //         'roomTypeId' => $room['roomTypeId'],
                //         'date' => $room['date'],
                //         // 'ratePlanId' => $request->input('ratePlanId')
                //     ],
                //     [
                //         'roomTypeId' => $room['roomTypeId'],
                //         'availability' => $room['availability'],
                //         'date' => $room['date'],
                //         'hotelId' => $request->input('hotelId'),
                //         'ratePlanId' => $request->input('ratePlanId')
                //     ]
                // );
                $roomDetails = Room::find($room['roomTypeId']);
                RoomActionHistory::create([
                    'hotelId' => $roomDetails->hotelId,
                    'roomId' => $roomDetails->id,
                    'userId' => auth()->id(), 
                    'action' => "Update Room",
                    'description' => "Update Room Availability",
                ]);

                $ctr++;
            }
            

            return response()->json(['message' => 'Room Availability Updated!', 'ctr'=> $ctr],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateRoomCloseOut(Request $request)
    {
        try {

            $ctr = 0;
            foreach($request->input('rooms') as $room)
            {
                Room::where('roomTypeId', $room['roomTypeId'])->where('date', $room['date'])
                        ->update([
                            'status' => $room['status']
                        ]);
                
                if($room['status'] == 0){
                    Room::where('roomTypeId', $room['roomTypeId'])->where('date', $room['date'])
                            ->update([
                                'availability' => 0
                            ]);
                }
                
                // $roomDetails = Room::where('roomTypeId', $room['roomTypeId'])->where('date', $room['date'])->where('ratePlanId', $request->input('ratePlanId'))->first();
                // $roomDetails->status = $room['status'];
                // if($room['status'] == 0)
                // {
                //     $roomDetails->availability = 0;
                // }

                // $roomDetails->save();
                $ctr++;

                $roomDetails = Room::find($room['roomTypeId']);

                RoomActionHistory::create([
                    'hotelId' => $roomDetails->hotelId,
                    'roomId' => $roomDetails->id,
                    'userId' => auth()->id(), 
                    'action' => "Update Room",
                    'description' => "Update Room Closee Out Dates",
                ]);
            }
            

            return response()->json(['message' => 'Room Close Out Dates Updated!', 'ctr'=> $request->input('ratePlanId')],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteRoom($id)
    {
        try {
            $roomDetails = Room::find($id);

            RoomActionHistory::create([
                'hotelId' => $roomDetails->hotelId,
                'roomId' => $roomDetails->id,
                'userId' => auth()->id(), 
                'action' => "Delete Room",
                'description' => "Delete Room",
            ]);

            $roomDetails->delete();

            return response()->json(['message' => 'Room Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateRoom($id)
    {
        try {
            $roomType = Room::find($id);
            $roomType->status = 1;
            $roomType->save();

            RoomActionHistory::create([
                'hotelId' => $roomType->hotelId,
                'roomId' => $roomType->id,
                'userId' => auth()->id(), 
                'action' => "Update Room",
                'description' => "Activate Room",
            ]);

            return response()->json(['message' => 'Room Activated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateRoom($id)
    {
        try {
            $roomType = Room::find($id);
            $roomType->status = 0;
            $roomType->save();

            RoomActionHistory::create([
                'hotelId' => $roomType->hotelId,
                'roomId' => $roomType->id,
                'userId' => auth()->id(), 
                'action' => "Update Room",
                'description' => "Deactivate Room",
            ]);

            return response()->json(['message' => 'Room Deactivated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function overviewRoom()
    {
        try {
            $roomTotalCount = Room::sum('availability');
            $roomNewCount = Room::where('created_at','>=',date('Y-m-d 00:00:00'))
                ->where('created_at','<=',date('Y-m-d 23:59:59'))->sum('availability');
            
            $roomMonthlyTotalCount = [];
            $roomMonthlyNewCount = [];

            $currentMonth = date('n');
            $months = [];

            for($i = 1; $i<=$currentMonth; $i++) {
                $indexPadded = sprintf("%02d", $i);
                $roomMonthlyNewCount[$i-1] = Room::whereYear('created_at',date('Y'))->whereMonth('created_at',$indexPadded)->sum('availability');
                $roomMonthlyTotalCount[$i-1] = Room::where('created_at','<=', date('Y-' .$indexPadded. '-t'))->sum('availability');
                $months[$i-1] = date("M", mktime(0, 0, 0, $indexPadded, 10));;
            }

            $activeRooms = Room::where('status', 1)->sum('availability');
            $inactiveRooms = Room::where('status', 0)->sum('availability');
            
            if($activeRooms == 0 || $roomMonthlyTotalCount == 0)
            {
                $activeRoomsPercentage = 0;
            }
            else
            {    
                $activeRoomsPercentage = $activeRooms / $roomTotalCount * 100;
            }

            if($inactiveRooms == 0 || $roomMonthlyTotalCount == 0)
            {
                $inactiveRoomsPercentage = 0;
            }
            else
            {
                $inactiveRoomsPercentage = $inactiveRooms / $roomTotalCount * 100;
            }

            return response()->json([
                'message' => 'success', 
                'roomTotalCount' => $roomTotalCount,
                'roomNewCount' => $roomNewCount,
                'roomMonthlyTotalCount' => $roomMonthlyTotalCount,
                'roomMonthlyNewCount' => $roomMonthlyNewCount,
                'months' => $months,
                'activeRooms' => $activeRooms,
                'inactiveRooms'=> $inactiveRooms,
                'activeRoomsPercentage' => round($activeRoomsPercentage),
                'inactiveRoomsPercentage' => round($inactiveRoomsPercentage),
            ],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function overviewRoombyHotel($id)
    {
        try {
            $roomTotalCount = Room::where('hotelId', $id)->sum('availability');
            $roomNewCount = Room::where('hotelId', $id)->where('created_at','>=',date('Y-m-d 00:00:00'))
                ->where('created_at','<=',date('Y-m-d 23:59:59'))->sum('availability');
            
            $roomMonthlyTotalCount = [];
            $roomMonthlyNewCount = [];

            $currentMonth = date('n');
            $months = [];

            for($i = 1; $i<=$currentMonth; $i++) {
                $indexPadded = sprintf("%02d", $i);
                $roomMonthlyNewCount[$i-1] = Room::where('hotelId', $id)->whereYear('created_at',date('Y'))->whereMonth('created_at',$indexPadded)->sum('availability');
                $roomMonthlyTotalCount[$i-1] = Room::where('hotelId', $id)->where('created_at','<=',date('Y-' .$indexPadded. '-t'))->sum('availability');
                $months[$i-1] = date("M", mktime(0, 0, 0, $indexPadded, 10));;
            }

            $activeRooms = Room::where('hotelId', $id)->where('status', 1)->sum('availability');
            $inactiveRooms = Room::where('hotelId', $id)->where('status', 0)->sum('availability');
            
            if($activeRooms == 0 || $roomMonthlyTotalCount == 0)
            {
                $activeRoomsPercentage = 0;
            }
            else
            {    
                $activeRoomsPercentage = $activeRooms / $roomTotalCount * 100;
            }

            if($inactiveRooms == 0 || $roomMonthlyTotalCount == 0)
            {
                $inactiveRoomsPercentage = 0;
            }
            else
            {
                $inactiveRoomsPercentage = $inactiveRooms / $roomTotalCount * 100;
            }

            return response()->json([
                'message' => 'success', 
                'roomTotalCount' => $roomTotalCount,
                'roomNewCount' => $roomNewCount,
                'roomMonthlyTotalCount' => $roomMonthlyTotalCount,
                'roomMonthlyNewCount' => $roomMonthlyNewCount,
                'months' => $months,
                'activeRooms' => $activeRooms,
                'inactiveRooms'=> $inactiveRooms,
                'activeRoomsPercentage' => round($activeRoomsPercentage),
                'inactiveRoomsPercentage' => round($inactiveRoomsPercentage),
            ],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getHotelRooms(Request $request, $id)
    {
        try {
            // $rooms = Room::with(['hotel', 'roomType'])->where('hotelId', $id)->get();
            // $rooms = Room::where('date', '>=', date('Y-m-d', strtotime($request->input('startDate'))))
            //         ->where('date','<=', date('Y-m-d', strtotime($request->input('endDate'))))
            //         ->where('hotelId', $id)
            //         ->where('status', 1)
            //         ->where('availability', '>', 0)
            //         ->with('roomType.hotel')
            //         ->limit(10)
            //         // ->groupBy('roomTypeId')
            //         ->get();
            $startDate = date('Y-m-d', strtotime($request->input('startDate')));
            $endDate = date('Y-m-d', strtotime($request->input('endDate')));
            $roomType = RoomType::where('hotelId', $id)->where('status', 1)->with('room', function($query) use ($startDate){
                                    $query->where('date', '>=', $startDate)
                                    ->where('status', 1)
                                    ->where('availability', '>', 0)
                                    ->where('sellingPrice', '>', 0)
                                    ->whereHas('ratePlan')
                                    ->where('ratePlanId', '!=', null)
                                    ->groupBy('roomTypeId', 'ratePlanId')
                                    ->with('ratePlan');
                        })->get();

            return response()->json(['message' => 'success', 'rooms' => $roomType],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeRoomMasayaPoints(Request $request)
    {
        try {
            foreach($request->input('roomTypes') as $roomType)
            {
                for ($currentDate = strtotime($request->input('startDate')); $currentDate <= strtotime($request->input('endDate')); $currentDate += (86400)) 
                {
                    $date = date('Y-m-d', $currentDate);
                    $room = Room::where('roomTypeId', $roomType['roomTypeId'])
                            ->where('date', $date)
                            ->where('sellingPrice', '>', 0)
                            ->where('ratePlanId', $request->input('ratePlanId'))
                            ->first();

                    if ($room != null)
                    {
                        $room->masayaPoints = $roomType['masayaPoints'];
                        $room->save();
                    }

                    RoomActionHistory::create([
                        'hotelId' => $room->hotelId,
                        'roomId' => $room->id,
                        'userId' => auth()->id(), 
                        'action' => "Update Room",
                        'description' => "Update Masaya Points",
                    ]);
                }
            }

            return response()->json(['message' => 'Room Masaya Points Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateRoomMasayaPoints(Request $request)
    {
        try {

            $ctr = 0;
            foreach($request->input('rooms') as $room)
            {
                Room::updateOrCreate(
                    [
                        'roomTypeId' => $room['roomTypeId'],
                        'date' => $room['date'],
                        'ratePlanId' => $request->input('ratePlanId')
                    ],
                    [
                        'roomTypeId' => $room['roomTypeId'],
                        'masayaPoints' => $room['masayaPoints'],
                        'date' => $room['date'],
                        'hotelId' => $request->input('hotelId'),
                        'ratePlanId' => $request->input('ratePlanId')
                    ]
                );

                $roomDetails = Room::find($room['roomTypeId']);

                RoomActionHistory::create([
                    'hotelId' => $roomDetails->hotelId,
                    'roomId' => $roomDetails->id,
                    'userId' => auth()->id(), 
                    'action' => "Update Room",
                    'description' => "Update Masaya Points",
                ]);

                $ctr++;
            }
            

            return response()->json(['message' => 'Room Masaya Points Updated!', 'ctr'=> $ctr],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
