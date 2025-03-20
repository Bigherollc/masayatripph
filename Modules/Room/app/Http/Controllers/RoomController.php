<?php

namespace Modules\Room\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Modules\Preference\Models\Currency;

class RoomController extends Controller
{
   public function getRoomTypes(Request $request,Hotel $hotel){
       $roomTypes = RoomType::where('hotelId', $hotel->id)->get();
       $dates = collect(CarbonPeriod::create(now(), now()->addDays(15)))->toArray();

       if($request->has('startDate') && $request->has('endDate')){
           $dates = collect(CarbonPeriod::create($request->startDate, $request->endDate))->toArray();
       }




       $roomTypes = $roomTypes->map(function ($roomType) use ($hotel,$dates){
           $roomDates = [];
           foreach ($dates as $date) {
               $room = Room::where('hotelId', $hotel->id)
                   ->where('roomTypeId', $roomType->id)
                   ->whereDate('date', Carbon::parse($date))
                   ->orderBy('date', 'desc')
                   ->select(['id', 'sellingPrice'])
                   ->first();

               $roomDates[] = $room ?? ['id' => null, 'sellingPrice' => 0];
           }

           $roomType['dates'] = $roomDates;
           return $roomType;
       });

       $currencies = Currency::all();

       return [
           'roomTypes' => $roomTypes,
           'dates' => $dates,
           'currencies' => $currencies
       ];
   }

   public function update(Request $request, $id)
   {
       $roomType = Room::find($id);
       $roomType->update([
           'sellingPrice' => $request->price,
       ]);
   }
   public function bulkUpdate(Request $request)
   {
       foreach ($request->data as $data){
           $roomType = Room::find($data['id']);
           $roomType->update([
               'sellingPrice' => $data['data'],
           ]);
       }
   }
    public function saveRoomRate(Request $request)
    {
        $startDate = Carbon::parse($request->startDate);
        $endDate = Carbon::parse($request->endDate);

        while ($startDate->lte($endDate)) {
            Room::updateOrInsert(
                [
                    'hotelId' => $request->hotelId,
                    'roomTypeId' => $request->roomType,
                    'date' => $startDate->format('Y-m-d'),
                ],
                [
                    'contractPrice' => $request->contractPrice,
                    'markupPercentage' => $request->markupPercentage,
                    'sellingPrice' => $request->sellingPrice,
                    'masayaPoints' => $request->masayaPoints,
                    'currency' => $request->currency,
                ]
            );

            $startDate->addDay();
        }

        return response()->json(["success" => true]);
    }
}
