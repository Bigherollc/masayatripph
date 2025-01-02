<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\HotelFacility;
use App\Models\Room;
use App\Models\RoomAmenity;
use App\Models\RoomDiscountRate;
use App\Models\RoomType;
use App\Models\RoomImage;
use App\Models\ActionHistory;
use App\Http\Requests\RoomTypeRequest;
use App\Http\Requests\RoomImageRequest;
use App\Models\RoomActionHistory;
use App\Models\TransactionHotelDetail;
use App\Models\TransactionStatus;
use App\Services\MasayaServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;



class RoomTypeController extends Controller
{
    public function fetchAllHotelRoomType($id)
    {
        try {
            $roomTypes = RoomType::with('hotel')->with('room')->with('roomImage')->where('hotelId', $id)->get();


            return response()->json(['message' => ' success', 'roomTypes' => $roomTypes],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchActiveRoomType($id) {
        try {
            $roomTypes = RoomType::with('hotel')->with('roomImage')->where('hotelId', $id)->where('status', 1)->get();

            return response()->json(['message' => ' success', 'roomTypes' => $roomTypes],200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeRoomType(RoomTypeRequest $request, $id)
    {
        try {
                $roomType = new RoomType([
                    'hotelId' =>  $request->input('hotelId'),
                    'type' => $request->input('type'),
                    'status' => 1,
                    'description' => $request->input('description'),
                    'bedConfiguration' => $request->input('bedConfiguration'),
                    'minimumOccupants' => $request->input('minimumOccupants') ? $request->input('minimumOccupants') : 0,
                    'maximumOccupants' => $request->input('maximumOccupants'),
                    'adultMax' => $request->input('adultMax'),
                    'adultMin' => $request->input('adultMin') ? $request->input('adultMin') : 0,
                    'childMax' => $request->input('childMax'),
                    'childMin' => $request->input('childMin') ? $request->input('childMin') : 0,
                ]);
                $roomType->save();

                for($i = 0; $i < count($request->input('image')); $i++)
                {
                    $isPrimary = $request->input('primaryImageIndex') == $i ? 1 : 0;
                    $roomImage = new RoomImage([
                        'roomTypeId' =>  $roomType->id,
                        'imagePath' => $request->input('image')[$i],
                        'status' => 1,
                        'isPrimary' => $isPrimary,
                    ]);

                    $roomImage->save();

                    ActionHistory::create([
                        'userId' => auth()->id(),
                        'action' => "Add Room Type Image",
                        'description' => "Added " . $request->input('type') . " in Room Type Images",
                    ]);
                }

                ActionHistory::create([
                    'userId' => auth()->id(),
                    'action' => "Add Room Type",
                    'description' => "Added " . $request->input('type') . " in Room Types",
                ]);

            return response()->json(['message' => 'Room Type Created!'],200);

        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getRoomType($id)
    {
        try {
            $roomType = RoomType::with('hotel')->with('roomImage')->where('id', $id)->first();
            return response()->json(['message' => 'success', 'roomType' => $roomType],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateRoomType(RoomTypeRequest $request, $id)
    {
        try {
            $roomType = RoomType::find($id);
            $roomType->type = $request->input('type');
            $roomType->description = $request->input('description');
            $roomType->bedConfiguration = $request->input('bedConfiguration');
            $roomType->minimumOccupants = $request->input('minimumOccupants');
            $roomType->maximumOccupants = $request->input('maximumOccupants');
            $roomType->adultMax = $request->input('adultMax');
            $roomType->adultMin = $request->input('adultMin');
            $roomType->childMax = $request->input('childMax');
            $roomType->childMin = $request->input('childMin');
            $roomType->status = $request->input('status');
            $roomType->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => "Update Room Type",
                'description' => "Updated " . $request->input('type') . " in Room Types",
            ]);

            return response()->json(['message' => 'Room Type Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateRoomTypeImages(RoomImageRequest $request)
    {
        try {
            if($request->input('newImageUpload'))
            {
                // RoomImage::where('roomTypeId', $request->input('roomTypeId'))->delete();
                for($i = 0; $i < count($request->input('imagePath')); $i++)
                {
                    $isPrimary = $request->input('primaryImageIndex') == $i ? 1 : 0;
                    $roomImage = new RoomImage([
                        'roomTypeId' => $request->input('roomTypeId'),
                        'imagePath' => $request->input('imagePath')[$i],
                        'isPrimary' => $isPrimary
                    ]);

                    $roomImage->save();

                    $roomType = RoomType::with('room')->find($request->input('roomTypeId'));

                    ActionHistory::create([
                        'userId' => auth()->id(),
                        'action' => "Update Room Type Image",
                        'description' => "Update {$roomType->type} in Room Type Images",
                    ]);
                }
            }

            $roomImages = RoomImage::where('roomTypeId', $request->input('roomTypeId'))->get();
            $ctr = 0;
            foreach($roomImages as $image)
            {
                if($request->input('toDelete')[$ctr] == 1)
                {
                    $this->deleteImage($image->id);
                }
                else
                {
                    $isPrimary = $request->input('primaryImageIndex') == $ctr ? 1 : 0;
                    $image->isPrimary = $isPrimary;
                    $image->save();

                    $ctr++;
                }
            }

            return response()->json(['message' => 'Room Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteRoomType($id)
    {
        try {
            $roomType = RoomType::find($id);
            $roomImages = RoomImage::where('roomTypeId', $id)->get();

            foreach($roomImages as $roomImage) {
                $roomImage->delete();
            }

            if (!$roomType) {
                return response()->json(['error' => 'Room Type not found!'], 404);
            }

            $type = $roomType->type;

            $roomType->delete();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => "Delete Room Type",
                'description' => "Deleted {$type} in Room Types",
            ]);


            return response()->json(['message' => 'Room Type Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateRoomType($id)
    {
        try {
            $roomType = RoomType::find($id);
            $roomType->status = 1;
            $roomType->save();

            return response()->json(['message' => 'Room Type Activated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateRoomType($id)
    {
        try {
            $roomType = RoomType::find($id);
            $roomType->status = 0;
            $roomType->save();

            return response()->json(['message' => 'Room Type Deactivated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchTopRooms(Request $request)
    {
        try {
        
            $results = TransactionHotelDetail::whereHas('room.ratePlan')
                ->select('roomId', DB::raw('COUNT(*) as total'))
                ->groupBy('roomId')
                ->get();
    
            $roomIds = $results->pluck('roomId');
            $roomTypeIds = [];
            $roomTypes = [];
            for($x=0; $x<count($roomIds); $x++)
            {
                $roomTypeIds[$x] = Room::where('id', $roomIds[$x])->first()->roomTypeId;
            }

            $uniqueRoomTypeIds = array_unique($roomTypeIds);

            for($y=0; $y<count($roomTypeIds); $y++)
            {
                if(!empty($uniqueRoomTypeIds[$y]))
                {
                    $z = count($roomTypes);
                    $roomTypes[$z] = Room::whereHas('ratePlan')
                    ->where('roomTypeId', $uniqueRoomTypeIds[$y])
                    ->where('date', '>=',  date('Y-m-d'))
                    ->where('availability', '>', 0)
                    ->where('status', 1)
                    ->select(
                        'roomTypeId',
                        DB::raw('MIN(sellingPrice) as price')
                    )
                    ->with([
                        'roomType',
                        'roomType.roomImage' => function ($query) {
                            $query->orderBy('isPrimary', 'DESC');
                        },
                        'hotel',
                    ])
                    ->groupBy('roomTypeId') 
                    ->get();
                }
            }

            if($request->wantsJson()){
                return response()->json(['message' => 'success', 'roomTypes' => $roomTypes],200);
            }else{
               return $roomTypes;
            }

            return response()->json(['message' => 'success', 'roomTypes' => $roomTypes],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getHotelRooms(Request $request, $hotelId = null)
    {
        try {
            $hotel = null;
            $rooms = Room::where('availability', '>', 0)
                            ->where('status', 1)
                            ->where('date', '>=',  date('Y-m-d'))
                            ->select('*', DB::raw('SUM(availability) as noOfRooms'))
                            ->orderBy('noOfRooms', 'DESC')
                            ->orderBy('sellingPrice', 'ASC')
                            ->with('hotel.hotelImage')
                            ->with('discountRate')
                            ->with('roomType.roomImage', function($query){
                                $query->where('isPrimary', 1);
                            });

            // $amenityCount = RoomAmenity::select('amenityId',DB::raw('COUNT(id) as count'))->groupBy('amenityId');
            $facilityCount = HotelFacility::select('facilityId', DB::raw('COUNT(id) as count'))->groupBy('facilityId')->whereHas('hotel.room.roomType');
            $propertyCount = Hotel::select('propertyTypeId', DB::raw('COUNT(id) as count'))->groupBy('propertyTypeId')->whereHas('room.roomType');

            if($hotelId!=null)
            {
                $rooms = $rooms->groupBy('roomTypeId')->where('hotelId', $hotelId);
                $hotel = Hotel::with('hotelImage')
                        ->with('hotelFacility.facility')
                        ->with('cancellation')
                        ->with('termsAndConditions')
                        ->with('hotelImage', function($query){
                            $query->orderBy('isPrimary', 'DESC');
                        })->find($hotelId);
                // $amenityCount = $amenityCount->whereHas('roomType', function($query) use ($hotelId){
                //     $query->where('hotelId', $hotelId);
                // });

                $facilityCount = $facilityCount->whereHas('hotel.room.roomType', function($query) use ($hotelId){
                    $query->where('hotelId', $hotelId);
                });

                $propertyCount = $propertyCount->whereHas('room.roomType', function($query) use ($hotelId){
                    $query->where('hotelId', $hotelId);
                });
            }
            else
            {
                $rooms = $rooms->groupBy('hotelId');
            }

            // if($request->input('amenityIds')!=null)
            // {
            //     $rooms = $rooms->whereHas('roomType.roomAmenity', function($query) use ($request) {
            //         $query->whereIn('amenityId', $request->input('amenityIds'));
            //     });
            // }

            if($request->input('facilityIds')!=null)
            {
                $rooms = $rooms->whereHas('hotel.hotelFacility', function($query) use ($request) {
                    $query->whereIn('facilityId', $request->input('facilityIds'));
                });
            }

            if($request->input('propertyTypeIds')!=null)
            {
                $rooms = $rooms->whereHas('hotel', function($query) use ($request) {
                    $query->whereIn('propertyTypeId', $request->input('propertyTypeIds'));
                });
            }

            $rooms = $rooms->get();
            // $amenityCount = $amenityCount->get();
            $facilityCount = $facilityCount->get();
            $propertyCount = $propertyCount->get();

            $highestPrice = Room::where('date', '>=', date('Y-m-d'))
                            ->where('status', 1
                            )->where('availability', '>', 0)
                            ->orderBy('sellingPrice', 'DESC')
                            ->first()['sellingPrice'];

            $lowestPrice = Room::where('date', '>=', date('Y-m-d'))
                            ->where('status', 1)
                            ->where('availability', '>', 0)
                            ->orderBy('sellingPrice', 'ASC')
                            ->first()['sellingPrice'];
            return response()->json([
                'message' => 'success',
                'rooms' => $rooms,
                'hotel' => $hotel,
                'highestPrice' => $highestPrice,
                'lowestPrice' => $lowestPrice,
                // 'amenityCount' => $amenityCount,
                'facilityCount' => $facilityCount,
                'propertyCount' => $propertyCount
            ],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getHotelRoomDetails($id)
    {
        try {
            $roomType = RoomType::with('hotel.hotelFacility.facility')
                                ->with('roomImage')
                                ->with('room.discountRate')
                                // ->with('roomAmenity', function($query){
                                //     $query->orderBy('isHighlight', 'DESC');
                                // })
                                // ->with('roomAmenity.amenity')
                                ->with('room', function($query){
                                    $query->where('status', 1)->where('availability', '>', 0)->where('date', '>=', date('Y-m-d'));
                                })->where('id', $id)->first();

            return response()->json(['message' => 'success', 'roomType' => $roomType],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getRoomTypeDates($roomTypeId, $ratePlanId, MasayaServices $masayaServices, Request $request)
    {
        try {
            Session::put('currency', $request->input('currency'));
            $dates = Room::where('roomTypeId', $roomTypeId)
                        ->where('ratePlanId', $ratePlanId)
                        ->where('status', 1)
                        ->where('availability', '>', 0)
                        ->where('sellingPrice', '>', 0)
                        ->where('date', '>=', date('Y-m-d'))
                        ->select('date', 'sellingPrice')->get();
            $data = [];
            $dateArray = [];
            $ctr = 0;
            foreach($dates as $date)
            {
                $dateArray[$ctr] = $date['date'];
                $data[$ctr]['date'] = $date['date'];
                $data[$ctr]['price'] = $masayaServices->convert($date['sellingPrice']);
                $ctr++;
            }



            return response()->json(['message' => 'success', 'dates' => $dateArray, 'data' => $data],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getRoomAvailability(Request $request, MasayaServices $masayaServices)
    {
        try {
            Session::put('currency', $request->input('currency'));
            $query = Room::with('discountRate')
                        ->where('roomTypeId', $request->input('roomTypeId'))
                        ->where('ratePlanId', $request->input('ratePlanId'));

            if(strpos($request->input('date'), 'to'))
            {
                $date = explode(' to ', $request->input('date'));
                $nights = (strtotime($date[1]) - strtotime($date[0])) / (60*60*24);
                if($nights > 1)
                {
                    $query = $query->where('date', '>=', date('Y-m-d', strtotime($date[0])))->where('date', '<=', date('Y-m-d', strtotime('-1 day '. $date[1])));
                }
                else
                {
                    $query = $query->where('date', date('Y-m-d', strtotime($date[0])));
                }

            }
            else
            {
                $searchDate = date('Y-m-d', strtotime($request->input('date')));
                $query = $query->where('date', $searchDate);
                $nights = 1;
            }


            $details = $query->get();
            $minimumAvailability =  $query->select(DB::raw('MIN(availability) as minimumAvailability'))->first()->minimumAvailability;

            $price = 0;
            $discount = 0;
            $masayaPoints = 0;
            $selectedRooms = [];
            $ctr = 0;
            foreach($details as $detail)
            {
                if($detail['discountRateId'] > 0)
                {
                    $roomDiscount = $detail['sellingPrice'] * ($detail['discount_rate']['rate']/100);
                    $discount += $roomDiscount;
                    $price += $detail['sellingPrice'] - $roomDiscount;
                }
                else
                {
                    $price += $detail->sellingPrice;
                }

                $selectedRooms[$ctr] = ['date' => $detail['date'], 'price' => $masayaServices->convert($detail['sellingPrice'])];
                $masayaPoints += $detail['masayaPoints'];
                $ctr++;
            }
            $price = $price * $request->input('noOfRooms');
            $converted = $masayaServices->convertValue($price);
            return response()->json(['message' => 'success',
            'details' => $details,
            'nights' => $nights,
            'converted' => $converted,
            'originalPrice' => $price,
            'minimumAvailability' => $minimumAvailability,
            'currency' => Session::get('currency'),
            'discount' => $discount,
            'masayaPoints' => $masayaPoints,
            'selectedRooms' => $selectedRooms],
            200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getRoomDetails(Request $request, $id)
    {
        try {
            $room = Room::where('id', $id)
                    ->with('ratePlan.inclusion.amenity')
                    ->with('discountRate')
                    ->with('roomType.roomImage', function($query){
                        $query->orderBy('isPrimary', 'DESC');
                    })
                    ->with('roomType.hotel')
                    ->with('hotel.cancellation')
                    ->with('hotel.termsAndConditions')
                    ->groupBy('roomTypeId')
                    ->select('*', DB::raw('MIN(sellingPrice) as price'))
                    // ->where('status', 1)
                    // ->where('availability', '>', 0)
                    ->get();
            $query = Room::where('availability', '>', 0)->where('sellingPrice', '>', 0)
                    ->where('roomTypeId', $room[0]['roomTypeId'])
                    ->where('ratePlanId', $room[0]['ratePlanId']);

            if(strpos($request->input('dates'), 'to'))
            {
                $dates = explode('to', $request->input('dates'));
                $startDate = date('Y-m-d', strtotime($dates[0]));
                $endDate = date('Y-m-d', strtotime($dates[1]));

                $query = $query->where('date', '>=', $startDate)->where('date', '<=', $endDate);
            }else {
                if($request->input('dates') != null){
                    $searchDate = date('Y-m-d', strtotime($request->input('dates')));
                } else {
                    $searchDate = date('Y-m-d');
                }
                $query = $query->whereDate('date', '>=', $searchDate);
            }

            $minPrice = $query->get()->min('sellingPrice');
            $minMasayaPoints = $query->get()->min('masayaPoints');


        //    $room = Room::where('roomTypeId', $id)
        //             ->whereHas('ratePlan')
        //             ->with('ratePlan.inclusion.amenity')
        //             ->with('discountRate')
        //             ->with('roomType.roomImage', function($query){
        //                 $query->where('isPrimary', 1);
        //             })
        //             ->with('roomType.hotel')
        //             ->groupBy('ratePlanId')
        //             ->select('*', DB::raw('MIN(sellingPrice) as price'))
        //             ->where('status', 1)
        //             ->where('availability', '>', 0)
        //             ->where('date', '>=', date('Y-m-d'))
        //             ->get();

            return response()->json(['message' => 'success', 'room' => $room, 'minPrice' => $minPrice, 'minMasayaPoints' => $minMasayaPoints],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteImage(Request $request, $id)
    {
        try {
            $roomImage = RoomImage::with('roomType')->find($id);

            $roomType = RoomType::with('room')->find($request->input('roomTypeId'));

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => "Delete Room Image",
                'description' => "Delete {$roomType->type} in Room Image",
            ]);

            Storage::delete($roomImage->imagePath);
            $roomImage->delete();

            return response()->json(['message' => 'Room Image Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}
