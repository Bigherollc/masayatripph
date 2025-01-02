<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\TransactionHotelDetail;
use App\Models\TransactionTravelPackageDetail;
use App\Models\TravelPackage;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CountryController extends Controller
{
    public function getCountries(Request $request)
    {
        try {
            $countries = Country::select(['id','code','name'])->get();

            if($request->wantsJson()){
                return response()->json(['message' => 'success', 'countries' => $countries],200);
            }else{
                return $countries;
            }

        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getCountryStatistics(Request $request)
    {
        try {
            $count = [];
            $i = 0;
            if($request->input('destinations') && is_array($request->input('destinations'))){
                foreach($request->input('destinations') as $destination){
                    $count[$i]['destination'] = $destination;
                    $count[$i]['hotel'] = Hotel::where('country', $destination)->where('status', 1)->where('contractExpiration', '>', date('Y-m-d'))->get()->count();
                    $count[$i]['tours'] = Voucher::with('travelPackage')->where('country', $destination)->where('status', 1)->where('validUntil', '>', date('Y-m-d'))->get()->count();
                    $i++;
                }
               if($request->wantsJson()){
                   return response()->json(['message' => 'success', 'count' => $count],200);
               }else{
                   return $count;
               }
            }

        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getDestinationDetails(Request $request)
    {
        try {
                $destination= $request->input('destination');
                // $hotels = [];
                $hotels = Hotel::whereHas('room.ratePlan')->whereHas('room', function ($q){
                            $q->where('date', '>=', date('Y-m-d'))
                            ->where('availability', '>=', 1)
                            ->where('status', 1);
                        })
                        ->where('contractExpiration', '>=', date('Y-m-d'))
                        ->where(function($q) use ($destination){
                            $q->orWhere('hotelName', 'LIKE', '%'.$destination.'%')
                            ->orWhere('city', 'LIKE', '%'.$destination.'%')
                            ->orWhere('country', 'LIKE', '%'.$destination.'%');
                        })
                        ->with(['room' => function($q) {
                            $q->where('date', '>=', date('Y-m-d'))
                              ->where('status', 1)
                              ->whereHas('ratePlan')
                              ->where('sellingPrice', '>', 0)
                              ->where('masayaPoints', '>', 0)
                              ->select('hotelId', 'masayaPoints', DB::raw('MIN(sellingPrice) as price'))
                              ->groupBy('hotelId'); // Group by hotelId to get one price per hotel
                        }])
                        ->with(['hotelImage' => function($q){
                            $q->where('isPrimary', 1);
                        }])
                        ->limit(6)->get();

                // check if we can get top hotels
                // $hotelId = TransactionHotelDetail::whereHas('hotel')->with('hotel', function($query) use ($destination){
                //                 $query->where('country', $destination);
                //             })
                //             ->groupBy('hotelId')
                //             ->select('*', DB::raw('SUM(count) as sale'))
                //             ->orderBy('sale', 'DESC')
                //             ->limit(6)
                //             ->get()->pluck('hotelId');

                // if(count($hotelId) > 0)
                // {
                //     for($x=0; $x<count($hotelId); $x++)
                //     {
                //         $hotels[$x]['hotel'] = Room::where('hotelId', $hotelId[$x])
                //                                 ->where('date', '>=', date('Y-m-d'))
                //                                 ->where('availability', '>=', 1)
                //                                 ->where('status', 1)
                //                                 ->whereHas('ratePlan')
                //                                 ->with('hotel.hotelImage', function($query){
                //                                     $query->where('isPrimary', 1);
                //                                 })
                //                                 ->select('*', DB::raw('MIN(sellingPrice) as price'))->get();
                //         $hotels[$x]['minPrice'] = $hotels[$x]['hotel'][0]['price'];
                //     }
                // }
                // else
                // {
                //     $hotelId = Hotel::groupBy('id')
                //                 ->where('country', $destination)->whereHas('room', function ($query){
                //                     $query->where('date', '>=', date('Y-m-d'))
                //                     ->where('availability', '>=', 1)
                //                     ->where('status', 1)
                //                     ->whereHas('ratePlan');
                //                 })->get()
                //                 ->pluck('id');

                //     for($x=0; $x<6; $x++)
                //     {
                //         $hotels[$x]['hotel'] = Room::where('hotelId', $hotelId[$x])
                //                                 ->with('hotel.hotelImage', function($query){
                //                                     $query->where('isPrimary', 1);
                //                                 })
                //                                 ->with('hotel', function($query) use ($destination){
                //                                     $query->where('country', $destination);
                //                                 })
                //                                 ->groupBy('hotelId')
                //                                 ->select('*', DB::raw('MIN(sellingPrice) as price'))->limit(1)->get();
                //         $hotels[$x]['minPrice'] = $hotels[$x]['hotel'][0]['price'];
                //     }
                // }

                // $hotelId = Hotel::where('country', 'LIKE', '%'.$destination.'%')
                //                 ->whereHas('room', function ($query){
                //                     $query->where('date', '>=', date('Y-m-d'))
                //                     ->where('availability', '>=', 1)
                //                     ->where('status', 1)
                //                     ->whereHas('ratePlan')
                //                     ->where('sellingPrice', '>', 0);
                //                 })->limit(6)->get()
                //                 ->pluck('id');

                // if(count($hotelId) > 0)
                // {
                //     for($x=0; $x<count($hotelId); $x++)
                //     {
                //         $hotels[$x]['hotel'] = Room::where('hotelId', $hotelId[$x])
                //                                 ->with('hotel.hotelImage', function($query){
                //                                     $query->where('isPrimary', 1);
                //                                 })
                //                                 ->where('sellingPrice', '>', 0)
                //                                 ->select('*', DB::raw('MIN(sellingPrice) as price'))
                //                                 ->groupBy('hotelId')
                //                                 ->limit(1)->get();
                //         $hotels[$x]['minPrice'] = $hotels[$x]['hotel'][0]['price'];
                //     }
                // }


                // check if we can get top tours
                $travelPackageId = TransactionTravelPackageDetail::whereHas('travelPackage.voucher')->with('travelPackage.voucher', function($query) use ($destination){
                                        $query->where('country', $destination);
                                    })
                                    ->groupBy('travelPackageId')
                                    ->select('*', DB::raw('SUM(count) as sale'))
                                    ->orderBy('sale', 'DESC')
                                    ->limit(6)
                                    ->get()->pluck('travelPackageId');

                $tours = Voucher::where('country', $destination)
                            ->whereHas('travelPackage', function($query){
                                $query->whereNotNull('id');
                            })
                            ->where('validUntil', '>=', date('Y-m-d'))
                            ->where('quantity', '>=', 1)
                            ->with('voucherImage', function($q){
                                $q->where('isPrimary', 1);
                            })
                            ->with('travelPackage');

                // if(count($travelPackageId) > 0)
                // {
                //     $tours = $tours->with('travelPackage', function($query) use ($travelPackageId){
                //         $query->whereIn('id', $travelPackageId);
                //     });
                // }
                $tours = $tours->limit(6)->get();
                return response()->json(['message' => 'success', 'hotels' => $hotels, 'tours' => $tours],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
