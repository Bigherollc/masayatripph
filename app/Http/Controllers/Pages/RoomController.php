<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\RatePlan;
use App\Models\Room;
use App\Models\RoomActionHistory;
use App\Models\RoomDiscountRate;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Input\Input;

class RoomController extends Controller
{
    public function index(Request $request, $id)
    {
        $client = new \GuzzleHttp\Client;
        $token = Auth::user()->createToken('auth_token')->plainTextToken;
        $hotelId = Crypt::decryptString($id);

        if (empty($request->input('dates'))) {
            $startDate = date('m/d/Y', strtotime('monday this week'));
            $endDate = date('m/d/Y', strtotime('+1 week sunday this week'));
        } else {
            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];
        }

        $dateRange = $startDate.' - '.$endDate;
        $noOfDays = (strtotime($endDate) - strtotime($startDate)) / (60 * 60 * 24);

        $datesArray = [];
        for ($currentDate = strtotime($startDate); $currentDate <= strtotime($endDate); $currentDate += (86400)) {
            $date = date('Y-m-d', $currentDate);
            $datesArray[] = $date;
        }
//
//        $response = $client->request('GET', config('app.url').'/api/room/'.$hotelId, [
//            'headers' => [
//                'Accept' => 'application/json',
//                'Authorization' => 'Bearer '.$token,
//            ],
//            'json' => [
//                'startDate' => $startDate,
//                'endDate' => $endDate,
//                'ratePlanId' => $request->input('ratePlan'),
//            ],
//        ]);

        $rooms = Room::with('discountRate')->where('date', '>=', date('Y-m-d', strtotime($startDate)))
            ->where('date', '<=', date('Y-m-d', strtotime($endDate)))
            ->where('hotelId', $hotelId);

        if ($request->input('ratePlan') > 0) {
            $rooms = $rooms->with('ratePlan')->whereHas('ratePlan')->where('ratePlanId', $request->input('ratePlan'));
        } else {
            $hotelDefaultRatePlan = RatePlan::whereHas('inclusion')->where('hotelId', $id)->whereDate('validUntil', '>=', date('Y-m-d'))->where('status', 1)->first();
            if ($hotelDefaultRatePlan != null) {
                $rooms = $rooms->with('ratePlan')->whereHas('ratePlan')->where('ratePlanId', $hotelDefaultRatePlan->id);
            }
        }

        $rooms = $rooms->get();

        $roomRates = ['rooms' => $rooms];

        $price = [];
        $availability = [];
        $status = [];
        $discount = [];
        $discountedPrice = [];
        $masayaPoints = [];


        foreach ($roomRates['rooms'] as $roomRate) {
            for ($x = 0; $x < count($datesArray); $x++) {
                if ($datesArray[$x] == $roomRate['date']) {
                    $price[$roomRate['roomTypeId']][$x] = $roomRate['sellingPrice'];
                    $availability[$roomRate['roomTypeId']][$x] = $roomRate['availability'];
                    $status[$roomRate['roomTypeId']][$x] = $roomRate['status'];
                    $discount[$roomRate['roomTypeId']][$x] = 0;
                    $masayaPoints[$roomRate['roomTypeId']][$x] = round($roomRate['masayaPoints']);
                    if ($roomRate['discount_rate']) {
                        $discount[$roomRate['roomTypeId']][$x] = $roomRate['discount_rate']['rate'];
                    }

                    $discountedPrice[$roomRate['roomTypeId']][$x] = $price[$roomRate['roomTypeId']][$x] - ($price[$roomRate['roomTypeId']][$x] * ($discount[$roomRate['roomTypeId']][$x] / 100));
                }
            }

        }



        $response = $client->request('GET', config('app.url').'/api/hotel/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
        ]);
        $hotel = json_decode($response->getBody()->getContents(), true);

        $response = $client->request('GET', config('app.url').'/api/roomType/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
        ]);
        $roomTypes = json_decode($response->getBody()->getContents(), true);

        $response = $client->request('GET', config('app.url').'/api/room/discount/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
        ]);
        $discountRates = json_decode($response->getBody()->getContents(), true);

        $response = $client->request('GET', config('app.url').'/api/room/discount/active/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
            'json' => [
                'startDate' => $startDate,
                'endDate' => $endDate,
            ],
        ]);
        $activeDiscountRates = json_decode($response->getBody()->getContents(), true);

        $response = $client->request('GET', config('app.url').'/api/actionHistory/room/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
            'json' => [
                'startDate' => $startDate,
                'endDate' => $endDate,
                'ratePlanId' => $request->input('ratePlan'),
            ],
        ]);
        $actionHistories = json_decode($response->getBody()->getContents(), true);
        $roomActionHistory = [];
        foreach ($roomTypes['roomTypes'] as $roomType) {
            $ctr = 0;
            foreach ($actionHistories['actionHistories'] as $actionHistory) {
                if ($roomType['id'] == $actionHistory['roomTypeId']) {
                    $roomActionHistory[$roomType['id']][$ctr] = $actionHistory['date'];
                    $ctr++;
                }
            }
        }

        $response = $client->request('GET', config('app.url').'/api/ratePlan/active/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
            'json' => [
                'startDate' => $startDate,
                'endDate' => $endDate,
            ],
        ]);
        $ratePlans = json_decode($response->getBody()->getContents(), true);
        $months = [];
        foreach ($roomTypes['roomTypes'] as $roomType) {
            $months[$roomType['id']] = [];
            if (! empty($roomActionHistory[$roomType['id']])) {
                foreach ($roomActionHistory[$roomType['id']] as $actionHistory) {
                    if (! in_array(date('M', strtotime($actionHistory)), $months[$roomType['id']])) {
                        array_push($months[$roomType['id']], date('M', strtotime($actionHistory)));
                    }
                }
            }
        }

        $thisRoomActionHistory = [];
        foreach ($roomTypes['roomTypes'] as $roomType) {
            for ($y = 0; $y < count($months[$roomType['id']]); $y++) {
                $count = -1;
                for ($x = 0; $x < count($roomActionHistory[$roomType['id']]); $x++) {
                    if (date('M', strtotime($roomActionHistory[$roomType['id']][$x])) == $months[$roomType['id']][$y]) {
                        $count += 1;
                        $ctr = $x;
                    }
                }
                $firstIndex = $ctr - $count;
                $monthName = date('F', strtotime($months[$roomType['id']][$y]));
                $firstDay = date('j', strtotime($roomActionHistory[$roomType['id']][$firstIndex]));
                $lastDay = date('j', strtotime($roomActionHistory[$roomType['id']][$ctr]));
                $thisRoomActionHistory[$roomType['id']][$y] = $monthName.' '.$firstDay.'-'.$lastDay;
            }
        }

        $errors = [];
        if (count($roomTypes['roomTypes']) == 0) {
            array_push($errors, 'No Room Type available under this hotel.');
        }

        if (count($ratePlans['ratePlans']) == 0) {
            array_push($errors, 'No Rate Plan available under this hotel.');
        }


        return view('roomDetails.index', [
            'pageType' => 'withHeader',
            'startDate' => date('Y-m-d', strtotime($startDate)),
            'endDate' => date('Y-m-d', strtotime($endDate)),
            'dateRange' => $dateRange,
            'noOfDays' => $noOfDays,
            'dates' => $datesArray,
            'roomRates' => $roomRates,
            'roomTypes' => $roomTypes['roomTypes'],
            'price' => $price,
            'hotel' => $hotel['hotel'],
            'availability' => $availability,
            'status' => $status,
            'discountRates' => $discountRates,
            'activeDiscountRates' => $activeDiscountRates,
            'discount' => $discount,
            'discountedPrice' => $discountedPrice,
            'masayaPoints' => $masayaPoints,
            'roomActionHistory' => $roomActionHistory,
            'ratePlans' => $ratePlans['ratePlans'],
            'hotelSubCategory' => true,
            'months' => $months,
            'actionHistory' => $thisRoomActionHistory,
            'errors' => $errors,
        ]);
    }

    public function details(Request $request, $id)
    {

        $client = new \GuzzleHttp\Client;
        $token = Auth::user()->createToken('auth_token')->plainTextToken;
        $hotelId = Crypt::decryptString($id);

        if (empty($request->input('dates'))) {
            $startDate = date('m/d/Y', strtotime('monday this week'));
            $endDate = date('m/d/Y', strtotime('+1 week sunday this week'));
        } else {
            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];
        }

        $dateRange = $startDate.' - '.$endDate;
        $noOfDays = (strtotime($endDate) - strtotime($startDate)) / (60 * 60 * 24);
        $data = [];

        $datesArray = [];
        $ctr = 0;
        for ($currentDate = strtotime($startDate); $currentDate <= strtotime($endDate); $currentDate += (86400)) {
            $date = date('Y-m-d', $currentDate);
            $datesArray[] = $date;
            $data['columns'][$ctr] = "<small style='color: darkgrey'>".date('D', strtotime($date)).'</small> <br>
                            <small>'.date('M d', strtotime($date)).'</small>';
            $ctr++;
        }

        $response = $client->request('GET', config('app.url').'/api/room/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
            'json' => [
                'startDate' => $startDate,
                'endDate' => $endDate,
                'ratePlanId' => $request->input('ratePlan'),
            ],
        ]);
        $roomRates = json_decode($response->getBody()->getContents(), true);

        $response = $client->request('GET', config('app.url').'/api/roomType/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
        ]);
        $roomTypes = json_decode($response->getBody()->getContents(), true);

        $response = $client->request('GET', config('app.url').'/api/ratePlan/active/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
            'json' => [
                'startDate' => $startDate,
                'endDate' => $endDate,
            ],
        ]);
        $ratePlans = json_decode($response->getBody()->getContents(), true);
        $data['ratePlans'] = $ratePlans['ratePlans'];

        $response = $client->request('GET', config('app.url').'/api/room/discount/active/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
            'json' => [
                'startDate' => $startDate,
                'endDate' => $endDate,
            ],
        ]);
        $activeDiscountRates = json_decode($response->getBody()->getContents(), true);
        $data['discountRates'] = $activeDiscountRates['discountRates'];
        $data['roomTypes'] = $roomTypes['roomTypes'];

        $price = [];
        $discount = [];
        $availability = [];
        $status = [];
        $masayaPoints = [];
        $discountedPrice = [];
        foreach ($roomRates['rooms'] as $roomRate) {
            for ($x = 0; $x < count($datesArray); $x++) {
                if ($datesArray[$x] == $roomRate['date']) {
                    $price[$roomRate['roomTypeId']][$x] = $roomRate['sellingPrice'];
                    $availability[$roomRate['roomTypeId']][$x] = $roomRate['availability'];
                    $status[$roomRate['roomTypeId']][$x] = $roomRate['status'];
                    $discount[$roomRate['roomTypeId']][$x] = 0;
                    $masayaPoints[$roomRate['roomTypeId']][$x] = round($roomRate['masayaPoints']);
                    if ($roomRate['discount_rate']) {
                        $discount[$roomRate['roomTypeId']][$x] = $roomRate['discount_rate']['rate'];
                    }

                    $discountedPrice[$roomRate['roomTypeId']][$x] = $price[$roomRate['roomTypeId']][$x] - ($price[$roomRate['roomTypeId']][$x] * ($discount[$roomRate['roomTypeId']][$x] / 100));
                }
            }

        }

        $y = 0;
        foreach ($roomTypes['roomTypes'] as $roomType) {
            $data['data'][$y][0] = '<span id="roomType'.$y.'">'.$roomType['type'].'<br><small>('.$roomType['bedConfiguration'].')</small></span>
                                    <input type="hidden" name="roomTypeId[]" value="'.$roomType['id'].'">';
            $data['masayaPoints'][$y][0] = '<span id="roomType'.$y.'">'.$roomType['type'].'<br><small>('.$roomType['bedConfiguration'].')</small></span>
                                    <input type="hidden" name="roomTypeId[]" value="'.$roomType['id'].'">';
            $data['availability'][$y][0] = '<span id="roomType'.$y.'">'.$roomType['type'].'<br><small>('.$roomType['bedConfiguration'].')</small></span>
                                            <input type="hidden" name="roomTypeId[]" value="'.$roomType['id'].'">';
            $data['closedOut'][$y][0] = '<span id="roomType'.$y.'">'.$roomType['type'].'<br><small>('.$roomType['bedConfiguration'].')</small></span>
                                    <input type="hidden" name="roomTypeId[]" value="'.$roomType['id'].'">';
            for ($z = 1; $z <= ($noOfDays + 1); $z++) {
                // rates
                $sellingPrice = ! empty($price[$roomType['id']][$z - 1]) ? $price[$roomType['id']][$z - 1] : 0;
                $discountVal = ! empty($discount[$roomType['id']][$z - 1]) ? $discount[$roomType['id']][$z - 1] : 0;
                $masayaPointVal = ! empty($masayaPoints[$roomType['id']][$z - 1]) ? $masayaPoints[$roomType['id']][$z - 1] : 0;
                $availabilityVal = ! empty($availability[$roomType['id']][$z - 1]) ? $availability[$roomType['id']][$z - 1] : 0;
                $statusVal = empty($status[$roomType['id']][$z - 1]) || $status[$roomType['id']][$z - 1] == 0 ? 'checked' : null;
                $statusText = ! empty($status[$roomType['id']][$z - 1]) && $status[$roomType['id']][$z - 1] == 1 ? 'Available' : 'Closed Out';
                $statusId = "'[".$y.']['.$z."]'";

                if ($discountVal == 0) {
                    $data['data'][$y][$z] = '<input type="number" name="rate['.$roomType['id'].'][]" class="form-control input-sm rates" disabled value="'.$sellingPrice.'" step="0.01" style="display: none">
                                            <small class="view-rates">'.$sellingPrice.'</span><br>';
                } else {
                    $data['data'][$y][$z] = '<input type="number" name="rate['.$roomType['id'].'][]" class="form-control input-sm rates" disabled value="'.$sellingPrice.'" step="0.01" style="display: none">
                                            <small class="view-rates">'.$sellingPrice.'</span><br>
                                            <small>'.$discountedPrice[$roomType['id']][$z - 1].' ('.$discount[$roomType['id']][$z - 1].'% OFF)</small>';
                }

                // masaya points
                if ($sellingPrice == 0) {

                    $data['masayaPoints'][$y][$z] = '<input type="text" name="masayaPoints['.$roomType['id'].'][]" class="form-control input-sm masayaPoints" disabled value="N/A" readonly style="display: none">
                                                        <span class="view-points">N/A</span>';
                    $data['availability'][$y][$z] = '<input type="text" name="availability['.$roomType['id'].'][]" class="form-control input-sm availability" disabled value="N/A" readonly style="display: none">
                                                        <span class="view-availability">N/A</span>';
                    $data['closedOut'][$y][$z] = '<label class="container">
                                                    <input type="checkbox" name="status['.$roomType['id'].'][]" class="input-sm close-out-readonly" disabled value="N/A" id="status['.$y.']['.$z.']">
                                                    <input type="hidden" name="statusValue['.$roomType['id'].'][]" value="N/A" id="statusValue['.$y.']['.$z.']">
                                                    <span class="checkmark"></span>
                                                    <p hidden>N/A</p>
                                                </label>';
                } else {
                    $data['masayaPoints'][$y][$z] = '<input type="number" name="masayaPoints['.$roomType['id'].'][]" class="form-control input-sm masayaPoints" disabled value="'.$masayaPointVal.'" style="display: none">
                                                        <span class="view-points">'.$masayaPointVal.'</span>';
                    $data['availability'][$y][$z] = '<input type="text" name="availability['.$roomType['id'].'][]" class="form-control input-sm availability" disabled value="'.$availabilityVal.'" style="display: none">
                                                        <span class="view-availability">'.$availabilityVal.'</span>';
                    $data['closedOut'][$y][$z] = ' <label class="container">
                                                    <input type="checkbox" name="status['.$roomType['id'].'][]" class="input-sm close-out" disabled '.$statusVal.' id="status['.$y.']['.$z.']" onclick="changeStatus('.$statusId.')">
                                                    <input type="hidden" name="statusValue['.$roomType['id'].'][]" value="'.$status[$roomType['id']][$z - 1].'" id="statusValue['.$y.']['.$z.']">
                                                    <span class="checkmark"></span>
                                                    <p hidden>'.$statusText.'</p>
                                                </label>';
                }

            }
            $y++;
        }

        $response = $client->request('GET', config('app.url').'/api/actionHistory/room/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
            'json' => [
                'startDate' => $startDate,
                'endDate' => $endDate,
                'ratePlanId' => $request->input('ratePlan'),
            ],
        ]);
        $actionHistories = json_decode($response->getBody()->getContents(), true);
        $roomActionHistory = [];
        foreach ($roomTypes['roomTypes'] as $roomType) {
            $ctr = 0;
            foreach ($actionHistories['actionHistories'] as $actionHistory) {
                if ($roomType['id'] == $actionHistory['roomTypeId']) {
                    $roomActionHistory[$roomType['id']][$ctr] = $actionHistory['date'];
                    $ctr++;
                }
            }
        }
        // foreach($roomTypes['roomTypes'] as $roomType)
        // {
        //     $ctr1 = 0;
        //     foreach($actionHistories['actionHistories'] as $actionHistory)
        //     {
        //         if($roomType['id'] == $actionHistory['roomTypeId'])
        //         {
        //             $data['roomActionHistory'][$roomType['id']][$ctr1] = date('M d', strtotime($actionHistory['date']));
        //             $ctr1++;
        //         }
        //     }
        // }

        foreach ($roomTypes['roomTypes'] as $roomType) {
            $months[$roomType['id']] = [];
            if (! empty($roomActionHistory[$roomType['id']])) {
                foreach ($roomActionHistory[$roomType['id']] as $actionHistory) {
                    if (! in_array(date('M', strtotime($actionHistory)), $months[$roomType['id']])) {
                        array_push($months[$roomType['id']], date('M', strtotime($actionHistory)));
                    }
                }
            }
        }

        foreach ($roomTypes['roomTypes'] as $roomType) {
            for ($y = 0; $y < count($months[$roomType['id']]); $y++) {
                $count = -1;
                for ($x = 0; $x < count($roomActionHistory[$roomType['id']]); $x++) {
                    if (date('M', strtotime($roomActionHistory[$roomType['id']][$x])) == $months[$roomType['id']][$y]) {
                        $count += 1;
                        $ctr = $x;
                    }
                }
                $firstIndex = $ctr - $count;
                $monthName = date('F', strtotime($months[$roomType['id']][$y]));
                $firstDay = date('j', strtotime($roomActionHistory[$roomType['id']][$firstIndex]));
                $lastDay = date('j', strtotime($roomActionHistory[$roomType['id']][$ctr]));
                $data['roomActionHistory'][$roomType['id']][$y] = $monthName.' '.$firstDay.'-'.$lastDay;
                $data['months'] = $months;
            }
        }

        // $ctr = 0;
        // foreach($roomTypes['roomTypes'] as $roomType)
        // {
        //     if(!empty($roomActionHistory[$roomType['id']]))
        //     {
        //         $ctr1 = 0;
        //         foreach($roomActionHistory[$roomType['id']] as $actionHistory)
        //         {
        //             $data['roomActionHistory'][$ctr][$ctr1] = '<small class="displayDates"><i>'.date('M d', strtotime($actionHistory)) .', </i></small>';
        //             $ctr1++;
        //         }
        //     }
        //     $ctr++;
        // }
        return $data;
    }

    public function add($id)
    {
        $client = new \GuzzleHttp\Client;
        $token = Auth::user()->createToken('auth_token')->plainTextToken;

        $hotelId = Crypt::decryptString($id);

        $response = $client->request('GET', config('app.url').'/api/hotel/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
        ]);
        $hotel = json_decode($response->getBody()->getContents(), true);

        $roomTypes = RoomType::where('hotelId', $hotelId)->get();

        return view('/room/add', [
            'pageType' => 'withHeader',
            'roomTypes' => $roomTypes,
            'id' => $hotelId,
            'hotel' => $hotel['hotel'],
        ]);

    }

    public function store(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);

            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];

            $roomTypes = [];
            $ctr = 0;
            while (! empty($request->input('roomTypeId'.$ctr))) {
                if ($request->input('check'.$ctr) == 'on') {
                    $roomType = [
                        'roomTypeId' => $request->input('roomTypeId'.$ctr),
                        'contractPrice' => $request->input('contractPrice'.$ctr),
                        'markupPercentage' => $request->input('markupPercentage'.$ctr),
                        'sellingPrice' => $request->input('sellingPrice'.$ctr),
                        'masayaPoints' => $request->input('masayaPoints'.$ctr),
                        'hotelId' => $hotelId,
                        'currency' => $request->input('currency'.$ctr),
                        'ratePlanId' => $request->input('ratePlan'),
                    ];
                    array_push($roomTypes, $roomType);
                }
                $ctr++;
            }


//            $response = $client->request('POST', config('app.url').'/api/room/store', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//                'json' => [
//                    'startDate' => $startDate,
//                    'endDate' => $endDate,
//                    'enabledDays' => $request->input('enabledDays'),
//                    'roomTypes' => $roomTypes,
//                    'discountRateId' => $request->input('discountRateId'),
//                ],
//            ]);

            $discountRate = null;
            if ($request->input('discountRateId') > 0) {
                $discountRate = RoomDiscountRate::find($request->input('discountRateId'));
            }



            foreach ($roomTypes as $roomType) {
                for ($currentDate = strtotime($startDate); $currentDate <= strtotime($endDate); $currentDate += (86400)) {

                    $date = date('Y-m-d', $currentDate);
                    if (in_array(date('D', strtotime($date)), $request->input('enabledDays')) == 1) {

                        $discountRateId = null;
                        if ($discountRate) {
                            if (strtotime($date) >= strtotime($discountRate->validFrom) && strtotime($date) <= strtotime($discountRate->validUntil)) {
                                $discountRateId = $discountRate->id;
                            }
                        }

                        $roomDetails = Room::where('roomTypeId', $roomType['roomTypeId'])
                            ->where('date', $date)
                            ->where('ratePlanId', $roomType['ratePlanId'])
                            ->first();
                        $roomTypeDetails = RoomType::find($roomType['roomTypeId']);
                        if ($roomDetails) {
                            $roomDetails->contractPrice = $roomType['contractPrice'];
                            $roomDetails->markupPercentage = $roomType['markupPercentage'];
                            $roomDetails->sellingPrice = $roomType['sellingPrice'];
                            $roomDetails->masayaPoints = $roomType['masayaPoints'];
                            $roomDetails->currency = $roomType['currency'];
                            $roomDetails->hotelId = $roomType['hotelId'];
                            $roomDetails->status = 1;
                            $roomDetails->discountRateId = $discountRateId;
                            $roomDetails->save();

                            RoomActionHistory::create([
                                'hotelId' => $roomTypeDetails->hotelId,
                                'roomId' => $roomDetails->id,
                                'userId' => auth()->id(),
                                'action' => 'Update Room',
                                'description' => 'Update Rates',
                            ]);
                        } else {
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
                                'currency' => $roomType['currency'],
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
                                'action' => 'Add Room',
                                'description' => 'Add Room Rates',
                            ]);
                        }
                    }
                }
            }

            DB::commit();


            $url = '/hotel/room/'.$id.'?dates='.$request->input('dates').'&ratePlan='.$request->input('ratePlan');

            return redirect($url)->withInput()->with([
                'response' => ['message' => 'Room Created!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }

    public function storeAvailability(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);

            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];

            $roomTypes = [];
            $ctr = 0;
            while (! empty($request->input('roomTypeId'.$ctr))) {
                if ($request->input('check'.$ctr) == 'on') {
                    $roomType = [
                        'roomTypeId' => $request->input('roomTypeId'.$ctr),
                        'availability' => $request->input('availability'.$ctr),
                    ];
                    array_push($roomTypes, $roomType);
                }
                $ctr++;
            }

            // dd($startDate, $endDate, $roomTypes, $request->input('ratePlan'));


            foreach ($roomTypes as $roomType) {
                for ($currentDate = strtotime($startDate); $currentDate <= strtotime($endDate); $currentDate += (86400)) {
                    $date = date('Y-m-d', $currentDate);
                    $room = Room::where('roomTypeId', $roomType['roomTypeId'])
                        ->where('date', $date)
                        // ->where('sellingPrice', '>', 0)
                        // ->where('ratePlanId', $request->input('ratePlanId'))
                        ->update(['availability' => $roomType['availability']]);


                    $roomDetails = Room::find($roomType['roomTypeId']);
                    RoomActionHistory::create([
                        'hotelId' => $roomDetails->hotelId,
                        'roomId' => $roomDetails->id,
                        'userId' => auth()->id(),
                        'action' => 'Update Room',
                        'description' => 'Update Room Availability',
                    ]);
                }
            }



            $url = '/hotel/room/'.$id.'?dates='.$request->input('dates').'&ratePlan='.$request->input('ratePlan');

            return redirect($url)->withInput()->with([
                'response' => ['message' => 'Room Availability Updated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function edit($hotelId, $roomId)
    {

        $client = new \GuzzleHttp\Client;
        $token = Auth::user()->createToken('auth_token')->plainTextToken;

        $hotelId = Crypt::decryptString($hotelId);
        $roomId = Crypt::decryptString($roomId);

        $response = $client->request('GET', config('app.url').'/api/hotel/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
        ]);
        $hotel = json_decode($response->getBody()->getContents(), true);

        $response = $client->request('GET', config('app.url').'/api/room/get/'.$roomId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
        ]);

        $room = json_decode($response->getBody()->getContents(), true);

        $response = $client->request('GET', config('app.url').'/api/roomType/'.$hotelId, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
        ]);
        $roomTypes = json_decode($response->getBody()->getContents(), true);

        return view('room.edit', [
            'pageType' => 'withHeader',
            'hotelId' => $hotelId,
            'hotel' => $hotel['hotel'],
            'roomId' => $roomId,
            'room' => $room['room'],
            'roomTypes' => $roomTypes,
        ]);

    }

    public function update(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString(($id));

            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];

            $rooms = [];

            $x = 0;
            foreach ($request->input('roomTypeId') as $roomType) {
                $y = 0;
                for ($currentDate = strtotime($startDate); $currentDate <= strtotime($endDate); $currentDate += (86400)) {
                    $date = date('Y-m-d', $currentDate);
                    $room = [
                        'roomTypeId' => $request->input('roomTypeId')[$x],
                        'date' => $date,
                        'sellingPrice' => $request->input('rate')[$roomType][$y],
                        'ratePlanId' => $request->input('ratePlan'),
                    ];

                    array_push($rooms, $room);
                    $y++;
                }

                $x++;
            }

            $response = $client->request('POST', config('app.url').'/api/room/update', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'rooms' => $rooms,
                    'hotelId' => $hotelId,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);
            $url = '/hotel/room/'.$id.'?dates='.$request->input('dates').'&ratePlan='.$request->input('ratePlan');

            return redirect($url)->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function updateAvailability(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString(($id));

            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];

            $rooms = [];

            $x = 0;
            foreach ($request->input('roomTypeId') as $roomType) {
                $y = 0;
                for ($currentDate = strtotime($startDate); $currentDate <= strtotime($endDate); $currentDate += (86400)) {
                    $date = date('Y-m-d', $currentDate);
                    if ($request->input('availability')[$roomType][$y] != 'N/A') {
                        $room = [
                            'roomTypeId' => $request->input('roomTypeId')[$x],
                            'date' => $date,
                            'availability' => $request->input('availability')[$roomType][$y],
                        ];

                        array_push($rooms, $room);
                    }
                    $y++;
                }

                $x++;
            }

            $response = $client->request('POST', config('app.url').'/api/room/availability/update', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'rooms' => $rooms,
                    'hotelId' => $hotelId,
                    'ratePlanId' => $request->input('ratePlan'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);
            $url = '/hotel/room/'.$id.'?dates='.$request->input('dates').'&ratePlan='.$request->input('ratePlan');

            return redirect($url)->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function updateCloseOut(Request $request, $id)
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString(($id));

            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];

            $rooms = [];

            $x = 0;
            foreach ($request->input('roomTypeId') as $roomType) {
                $y = 0;
                for ($currentDate = strtotime($startDate); $currentDate <= strtotime($endDate); $currentDate += (86400)) {
                    $date = date('Y-m-d', $currentDate);
                    if ($request->input('statusValue')[$roomType][$y] != 'N/A') {
                        $room = [
                            'roomTypeId' => $request->input('roomTypeId')[$x],
                            'date' => $date,
                            'status' => $request->input('statusValue')[$roomType][$y],
                        ];

                        array_push($rooms, $room);
                    }
                    $y++;
                }

                $x++;
            }

            // return $rooms;

            $response = $client->request('POST', config('app.url').'/api/room/close/update', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'rooms' => $rooms,
                    'hotelId' => $hotelId,
                    'ratePlanId' => $request->input('ratePlan'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);
            // return $response;
            $url = '/hotel/room/'.$id.'?dates='.$request->input('dates').'&ratePlan='.$request->input('ratePlan');

            return redirect($url)->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('DELETE', config('app.url').'/api/room/delete/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function activate($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('PUT', config('app.url').'/api/room/activate/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function deactivate(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('PUT', config('app.url').'/api/room/deactivate/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function deactivateMany(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->input('id'));
            foreach ($ids as $id) {
                $response = $client->request('PUT', config('app.url').'/api/room/deactivate/'.$id, [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer '.$token,
                    ],
                ]);
            }

            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function storeMasayaPoints(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);

            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];

            $roomTypes = [];
            $ctr = 0;
            while (! empty($request->input('roomTypeId'.$ctr))) {
                if ($request->input('check'.$ctr) == 'on') {
                    $roomType = [
                        'roomTypeId' => $request->input('roomTypeId'.$ctr),
                        'masayaPoints' => $request->input('masayaPoints'.$ctr),
                    ];
                    array_push($roomTypes, $roomType);
                }
                $ctr++;
            }

            $response = $client->request('POST', config('app.url').'/api/room/masayaPoints/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'roomTypes' => $roomTypes,
                    'ratePlanId' => $request->input('ratePlan'),
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);
            $url = '/hotel/room/'.$id.'?dates='.$request->input('dates').'&ratePlan='.$request->input('ratePlan');

            return redirect($url)->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function updateMasayaPoints(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString(($id));

            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];

            $rooms = [];

            $x = 0;
            foreach ($request->input('roomTypeId') as $roomType) {
                $y = 0;
                for ($currentDate = strtotime($startDate); $currentDate <= strtotime($endDate); $currentDate += (86400)) {
                    $date = date('Y-m-d', $currentDate);
                    if ($request->input('masayaPoints')[$roomType][$y] != 'N/A') {
                        $room = [
                            'roomTypeId' => $request->input('roomTypeId')[$x],
                            'date' => $date,
                            'masayaPoints' => $request->input('masayaPoints')[$roomType][$y],
                        ];

                        array_push($rooms, $room);
                    }
                    $y++;
                }

                $x++;
            }

            $response = $client->request('POST', config('app.url').'/api/room/masayaPoints/update', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'rooms' => $rooms,
                    'hotelId' => $hotelId,
                    'ratePlanId' => $request->input('ratePlan'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            // return $response;

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
