<?php

namespace Modules\Room\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\RatePlan;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Modules\Preference\Models\Currency;

class RoomController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:membership rooms list,admin'])->only(['getRoomTypes','getRatePlan']);
        $this->middleware(['permission:membership rooms update,admin'])->only(['bulkUpdate', 'saveRoomRate']);
    }
    public function getRoomTypes(Request $request, Hotel $hotel)
    {
        $roomTypes = RoomType::where('hotelId', $hotel->id)->get();

        $startDate = now()->utc();
        $endDate = now()->addDays(13)->utc();

        if ($request->has('startDate') && $request->has('endDate')) {
            $startDate = $request->startDate;
            $endDate = $request->endDate;
        }

        $dates = collect(CarbonPeriod::create($startDate, $endDate))->toArray();


        $roomTypes = $roomTypes->map(function ($roomType) use ($hotel, $dates,$request) {
            $roomDates = [];
            foreach ($dates as $date) {
                $room = Room::where('hotelId', $hotel->id)
                    ->where('roomTypeId', $roomType->id)
                    ->when($request->ratePlan,function ($query) use ($request){
                        $query->where('ratePlanId',$request->ratePlan);
                    })
                    ->whereDate('date', Carbon::parse($date))
                    ->orderBy('date', 'desc')
                    ->select(['id', 'sellingPrice','masayaPoints','availability','status','date'])
                    ->first();


                $roomDates[] = $room ?? ['id' => null, 'sellingPrice' => 0, 'date' => $date,'masayaPoints' => 0,'availability' => 0,'status' => 0, 'date' => null];
            }


            $roomType['dates'] = $roomDates;
            return $roomType;
        });

        $currencies = Currency::all();


        return [
            'roomTypes' => $roomTypes,
            'dates' => $dates,
            'selectedDate' => [$startDate, $endDate],
            'currencies' => $currencies,
        ];
    }

    public function getRatePlan( Hotel $hotel)
    {
        $ratePlans = RatePlan::where('hotelId',$hotel->id)->get();
        return $ratePlans;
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
        foreach ($request->data as $data) {
            $roomType = Room::find($data['id']);

            if($data['type'] === 'status'  && $data['data'] === false){
                $roomType->update([
                    'availability' => 0,
                ]);
            }

            if ($request->has('ratePlan')) {
                $roomType->update([
                    'ratePlanId' => $request->get('ratePlan'),
                ]);
            }

            $roomType->update([
                $data['type'] => $data['data'] ?? 0,
            ]);

        }
    }

    public function saveRoomRate(Request $request)
    {
        abort_if(!$request->roomTypes, 405);

        $startDate = Carbon::parse($request->startDate)->utc();
        $endDate = Carbon::parse($request->endDate)->utc();
        $selectedDays = $request->selectedDay ?? [];
        $ratePlan = $request->ratePlan ?? null;

        foreach ($request->roomTypes as $data) {
            $currentDate = clone $startDate;

            while ($currentDate->lte($endDate)) {
                $dayName = $currentDate->format('l'); // Get current day name

                // Only update records if the current day is in the selected days array
                if (in_array($dayName, $selectedDays, true)) {
                    $updateData = [];

                    if (isset($data['contractPrice'])) {
                        $updateData['contractPrice'] = (double)$data['contractPrice'];
                    }

                    if (isset($data['markupPercentage'])) {
                        $updateData['markupPercentage'] = (double)$data['markupPercentage'];
                    }

                    if (isset($data['sellingPrice'])) {
                        $updateData['sellingPrice'] = (double)$data['sellingPrice'];
                    }

                    if (isset($data['masayaPoints'])) {
                        $updateData['masayaPoints'] = (double)$data['masayaPoints'];
                    }

                    if (isset($data['currency'])) {
                        $updateData['currency'] = $data['currency'];
                    }
                    if (isset($data['availability'])) {
                        $updateData['availability'] = $data['availability'];
                    }

                    if (!empty($updateData)) {
                        $room = Room::updateOrCreate(
                            [
                                'hotelId' => $data['hotelId'],
                                'roomTypeId' => $data['id'],
                                'date' => $currentDate->format('Y-m-d'),
                                'ratePlanId' => $ratePlan,
                            ],
                            $updateData
                        );
                        info("Updated: " . json_encode($room));
                    }
                }

                $currentDate->addDay(); // Move to the next date
            }
        }


        return response()->json(["success" => true]);
    }

}
