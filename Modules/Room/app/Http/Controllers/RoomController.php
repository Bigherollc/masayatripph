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
    public function getRoomTypes(Request $request, Hotel $hotel)
    {
        $roomTypes = RoomType::where('hotelId', $hotel->id)->get();

        $startDate = now();
        $endDate = now()->addDays(13);

        if ($request->has('startDate') && $request->has('endDate')) {
            $startDate = $request->startDate;
            $endDate = $request->endDate;
        }

        $dates = collect(CarbonPeriod::create($startDate, $endDate))->toArray();


        $roomTypes = $roomTypes->map(function ($roomType) use ($hotel, $dates) {
            $roomDates = [];
            foreach ($dates as $date) {
                $room = Room::where('hotelId', $hotel->id)
                    ->where('roomTypeId', $roomType->id)
                    ->whereDate('date', Carbon::parse($date))
                    ->orderBy('date', 'desc')
                    ->select(['id', 'sellingPrice'])
                    ->first();

                $roomDates[] = $room ?? ['id' => null, 'sellingPrice' => 0, 'date' => $date];
            }

            $roomType['dates'] = $roomDates;
            return $roomType;
        });

        $currencies = Currency::all();

        return [
            'roomTypes' => $roomTypes,
            'dates' => $dates,
            'selectedDate' => [$startDate, $endDate],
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
        foreach ($request->data as $data) {
            $roomType = Room::updateOrInsert([
                'hotelId' => $data['hotelId'],
                'id' => $data['id'],
                'roomTypeId' => $data['roomId'],
            ],
                [
                    'hotelId' => $data['hotelId'],
                    'contractPrice' => (double)$data['contractPrice'] ?? 0,
                    'markupPercentage' => (double)$data['markupPercentage'] ?? 0,
                    'sellingPrice' => (double)$data['sellingPrice'] ?? 0,
                    'masayaPoints' => (double)$data['masayaPoints'] ?? 0,
                    'roomTypeId' => $data['roomId'],
                ],
            );

        }
    }

    public function saveRoomRate(Request $request)
    {
        abort_if(!$request->roomTypes, 405);

        $startDate = Carbon::parse($request->startDate);
        $endDate = Carbon::parse($request->endDate);
        $selectedDays = $request->selectedDay ?? [];

        foreach ($request->roomTypes as $data) {
            $currentDate = clone $startDate;
            while ($currentDate->lte($endDate)) {

                if (in_array($currentDate->format('l'), $selectedDays)) {
                    Room::updateOrInsert(
                        [
                            'hotelId' => $data['hotelId'],
                            'roomTypeId' => $data['id'],
                            'date' => $currentDate->format('Y-m-d'),
                        ],
                        [
                            'contractPrice' => (double)$data['contractPrice'],
                            'markupPercentage' => (double)$data['markupPercentage'],
                            'sellingPrice' => (double)$data['sellingPrice'],
                            'masayaPoints' => (double)$data['masayaPoints'],
                            'currency' => $data['currency'],
                        ]
                    );
                }

                $currentDate->addDay(); // Move to the next date
            }
        }

        return response()->json(["success" => true]);
    }
}
