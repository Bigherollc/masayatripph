<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\TransactionHotelDetail;
use App\Models\TransactionStatus;
use App\Models\TransactionTravelPackageDetail;
use App\Models\TravelPackage;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getHotelRoomData(Request $request)
    {
        try {
            $hotels = Hotel::get();
            $hotelSales = [];
            $hotelNames = [];
            $active = [];
            $inactive = [];
            $expired = [];
            $expiringThisMonth = [];

            foreach($hotels as $hotel)
            {
                if(date('Y-m', strtotime($hotel->contractExpiration)) == strtotime(date('Y-m')))
                {
                    array_push($expiringThisMonth, $hotel);
                }
                else if(strtotime($hotel->contractExpiration) < strtotime(date('Y-m-d')))
                {
                    array_push($expired, $hotel);
                }

                if($hotel->status == 1)
                {
                    array_push($active, $hotel);
                }
                else
                {
                    array_push($inactive, $hotel);
                }

                $sumOfSales = TransactionHotelDetail::where('hotelId', $hotel->id)->sum('count');
                array_push($hotelSales, $sumOfSales);
                array_push($hotelNames, $hotel->hotelName);
            }

            // HOTELS
            $hotelsWithSales = Hotel::whereHas('room.transactionHotelDetail')->groupBy('id')->get(['id']);

            // Get hotel without sales
            $hotelsWithoutSales = Hotel::whereNotIn('id', $hotelsWithSales)->limit(10)->get();
            $hotelsWithoutSalesCount = count($hotelsWithoutSales);
            $leastIds = [];
            $leastHotel = [];
            $topHotel = [];
            for($w=0; $w<$hotelsWithoutSalesCount; $w++)
            {
                $leastIds[$w] = $hotelsWithoutSales[$w]['id'];
                $leastHotel[$w]['hotelName'] = $hotelsWithoutSales[$w]['hotelName'];
                $leastHotel[$w]['sale'] = 0;
            }

            // If least hotels is less than 10
            if($hotelsWithoutSalesCount < 10)
            {
                $diff = 10 - $hotelsWithoutSalesCount;
                $diffLeastHotel = TransactionHotelDetail::with('hotel')
                        ->groupBy('hotelId')
                        ->select('*', DB::raw('SUM(count) as sale'))
                        ->orderBy('sale', 'ASC')
                        ->whereNotIn('hotelId', $leastIds)
                        ->limit($diff)
                        ->get();

                if(count($diffLeastHotel) > 0)
                {
                    for($x=0; $x<count($diffLeastHotel); $x++)
                    {
                        
                        $tempLeastHotel = ['hotelName' => $diffLeastHotel[$x]['hotel']['hotelName'], 'sale' => $diffLeastHotel[$x]['sale']];
                        array_push($leastHotel, $tempLeastHotel);
                        // $leastHotel[$hotelCount+$x] = $diffLeastHotel[$x];
                    }
                }
            }

            $topHotelQuery = TransactionHotelDetail::whereHas('hotel')->with('hotel')
                        ->groupBy('hotelId')
                        ->select('*', DB::raw('SUM(count) as sale'))
                        ->orderBy('sale', 'DESC')
                        ->limit(10)
                        ->get();
            for($y = 0; $y<count($topHotelQuery); $y++)
            {
                $tempTopHotel = ['hotelName' => $topHotelQuery[$y]['hotel']['hotelName'], 'sale' => $topHotelQuery[$y]['sale']];
                array_push($topHotel, $tempTopHotel);
            }

            usort($topHotel, function($a, $b) {
                return $b['sale'] - $a['sale'];
            });

            usort($leastHotel, function($a, $b) {
                return $a['sale'] - $b['sale'];
            });

            // CITIES
            $citiesWithSales = Hotel::whereHas('room.transactionHotelDetail')->groupBy('city')->get(['city']);
            $leastCity = [];
            $citiesWithoutSale = Hotel::whereNotIn('city', $citiesWithSales)->groupBy('city')->limit(10)->get(['city']);
            $citiesWithoutSaleCount = count($citiesWithoutSale);
            for($w=0; $w<$citiesWithoutSaleCount; $w++)
            {
                $leastCity[$w]['city'] = $citiesWithoutSale[$w]['city']; 
                $leastCity[$w]['sale'] = 0; 
            }

            $topCity = [];
            $tempCity = [];
            for($x=0; $x<count($citiesWithSales); $x++)
            {
                $citySales = Hotel::whereHas('transactionHotelDetail')->where('city', $citiesWithSales[$x]->city)->get('id');
                $tempCity[$x] = $citySales;
                $topCity[$x]['city'] = $citiesWithSales[$x]->city;
                if($citiesWithoutSaleCount < 10)
                {
                    $tempLeastCity = ['city' => $citiesWithSales[$x]->city];
                    array_push($leastCity, $tempLeastCity);
                }
            }

            for($y=0; $y<count($tempCity); $y++)
            {
                $topCitySale = 0;
                $leastCitySale = 0;
                for($z=0; $z<count($tempCity[$y]); $z++)
                {
                    $myCitySales = TransactionHotelDetail::where('hotelId', $tempCity[$y][$z]['id'])->select(DB::raw('SUM(count) as sale'))->get('sale');
                    $topCitySale += $myCitySales[0]['sale'];
                    $leastCitySale += $myCitySales[0]['sale'];
                }

                
                if($citiesWithoutSaleCount < 10)
                {
                    $leastCity[$citiesWithoutSaleCount+$y]['sale'] = $leastCitySale;
                }

                $topCity[$y]['sale'] = $topCitySale;
            }

            usort($topCity, function($a, $b) {
                return $b['sale'] - $a['sale'];
            });

            usort($leastCity, function($a, $b) {
                return $a['sale'] - $b['sale'];
            });


            // COUNTRIES
            $countriesWithSales = Hotel::whereHas('transactionHotelDetail')->groupBy('country')->limit(10)->get(['country']);
            $leastCountry = [];
            $countriesWithoutSale = Hotel::whereNotIn('country', $countriesWithSales)->groupBy('country')->limit(10)->get(['country']);
            $countriesWithoutSaleCount = count($countriesWithoutSale);
            for($w=0; $w<$countriesWithoutSaleCount; $w++)
            {
                $leastCountry[$w]['country'] = $countriesWithoutSale[$w]['country']; 
                $leastCountry[$w]['sale'] = 0; 
            }

            $topCountry = [];
            $tempCountry = [];
            for($x=0; $x<count($countriesWithSales); $x++)
            {
                $countrySales = Hotel::whereHas('transactionHotelDetail')->where('country', $countriesWithSales[$x]->country)->get('id');
                $tempCountry[$x] = $countrySales;
                $topCountry[$x]['country'] = $countriesWithSales[$x]->country;
                if($countriesWithoutSaleCount < 10)
                {
                    $tempLeastCountry = ['country' => $countriesWithSales[$x]->country];
                    array_push($leastCountry, $tempLeastCountry);
                }
            }

            for($y=0; $y<count($tempCountry); $y++)
            {
                $topCountrySale = 0;
                $leastCountrySale = 0;
                for($z=0; $z<count($tempCountry[$y]); $z++)
                {
                    $myCountrySales = TransactionHotelDetail::where('hotelId', $tempCountry[$y][$z]['id'])->select(DB::raw('SUM(count) as sale'))->get('sale');
                    $topCountrySale += $myCountrySales[0]['sale'];
                    $leastCountrySale += $myCountrySales[0]['sale'];
                }

                
                if($countriesWithoutSaleCount < 10)
                {
                    $leastCountry[$countriesWithoutSaleCount+$y]['sale'] = $leastCountrySale;
                }

                $topCountry[$y]['sale'] = $topCountrySale;
            }

            // sort to descending order 
            usort($topCountry, function($a, $b) {
                return $b['sale'] - $a['sale'];
            });

            usort($leastCountry, function($a, $b) {
                return $a['sale'] - $b['sale'];
            });
            $year = date('Y');
            $month = date('m');
            $cancelled = TransactionStatus::cancelled();
            $cancelledByMasaya = TransactionStatus::cancelledByMasaya();
            $paid = TransactionStatus::paid();
            $used = TransactionStatus::used();
            $earn = TransactionStatus::earn();

            $totalRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereNotNull('transactionNumber')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $totalBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->get()->count();
             
            $totalRoomCount = TransactionHotelDetail::whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used){
                                $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                            })->get()->sum('count');

            $dailyRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereDate('orderDate', date('Y-m-d'))
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->whereNotNull('transactionNumber')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $dailyEpicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereDate('orderDate', date('Y-m-d'))
                                ->where('paymentMethod', 'Epic Points')
                                ->whereNotNull('transactionNumber')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');
                                
            $dailyMasayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereDate('orderDate', date('Y-m-d'))
                                ->where('paymentMethod', 'Masaya Points')
                                ->whereNotNull('transactionNumber')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $dailyBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereDate('orderDate', date('Y-m-d'))
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->get()->count();

            $dailyGuest = TransactionHotelDetail::whereDate('checkIn', date('Y-m-d'))->groupBy('transactionDealsId')->whereHas('transactionDeal.transaction', function($query) use ($paid, $used, $earn){
                                $query->whereIn('transactionStatusId', [$paid, $used, $earn]);
                            })->get()->count();
            
            $dailyRoomCount = TransactionHotelDetail::where('checkIn', date('Y-m-d'))->orWhere('checkOut', date('Y-m-d'))->groupBy('transactionDealsId')->select(DB::raw('SUM(count) as roomCount'))
                            ->whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used){
                                $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                            })->get();
            $dailyRoomCount = count($dailyRoomCount) == 0 ? 0 : $dailyRoomCount[0]['roomCount'];

            $monthlyRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereYear('orderDate', $year)
                                ->whereMonth('orderDate', $month)
                                ->whereNotNull('transactionNumber')
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');
            
            $monthlyEpicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereYear('orderDate', $year)
                                ->whereMonth('orderDate', $month)
                                ->whereNotNull('transactionNumber')
                                ->where('paymentMethod', 'Epic Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $monthlyMasayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereYear('orderDate', $year)
                                ->whereMonth('orderDate', $month)
                                ->whereNotNull('transactionNumber')
                                ->where('paymentMethod', 'Masaya Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $monthlyBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereYear('orderDate', $year)
                                ->whereMonth('orderDate', $month)
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->get()->count();
            $monthlyRoomCount = TransactionHotelDetail::whereMonth('checkIn', $month)
                                ->whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used){
                                    $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                })->get()->sum('count');

            $annualRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereYear('orderDate', $year)
                                ->whereNotNull('transactionNumber')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $annualEpicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereYear('orderDate', $year)
                                ->whereNotNull('transactionNumber')
                                ->where('paymentMethod', 'Epic Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $annualMasayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereYear('orderDate', $year)
                                ->whereNotNull('transactionNumber')
                                ->where('paymentMethod', 'Masaya Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $annualBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->whereYear('orderDate', $year)
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->get()->count();

            $annualRoomCount = TransactionHotelDetail::whereYear('checkIn', $year)
                                ->whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used){
                                    $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                })->get()->sum('count');
            // $annualRoomCount = Room::where('status', 1)->where('date', '>=', date('Y-m-d'))->whereYear('date', $year)->select(DB::raw('SUM(availability) as roomCount'))->get('roomCount');

            $currentMonth = date('n');
            $months = [];
            for($i = 1; $i<=$currentMonth; $i++) {
                $indexPadded = sprintf("%02d", $i);
                // $roomMonthlyNewCount[$i-1] = Room::whereYear('created_at',date('Y'))->whereMonth('created_at',$indexPadded)->sum('availability');
                $monthlySales[$i-1] = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                    ->where('orderDate', '<=', date('Y-' .$indexPadded. '-t'))
                                    ->where('orderDate', '>=', date('Y-' .$indexPadded. '-01'))   
                                    ->whereNotNull('transactionNumber')
                                    ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                    ->sum('totalPrice');

                $monthlyEpicSales[$i-1] = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                    ->where('orderDate', '<=', date('Y-' .$indexPadded. '-t'))
                                    ->where('orderDate', '>=', date('Y-' .$indexPadded. '-01'))   
                                    ->whereNotNull('transactionNumber')
                                    ->where('paymentMethod', 'Epic Points')
                                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                    ->sum('totalPrice');

                $monthlyMasayaSales[$i-1] = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                    ->where('orderDate', '<=', date('Y-' .$indexPadded. '-t'))
                                    ->where('orderDate', '>=', date('Y-' .$indexPadded. '-01'))   
                                    ->whereNotNull('transactionNumber')
                                    ->where('paymentMethod', 'Masaya Points')
                                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                    ->sum('totalPrice');
                $months[$i-1] = date("M", mktime(0, 0, 0, $indexPadded, 10));;
            }

            $i = 0;
            for ($currentDate = strtotime($request->post('startDate')); $currentDate <= strtotime($request->post('endDate')); $currentDate += (86400)) 
            {
                $revenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                            ->whereDate('orderDate', date('Y-m-d', $currentDate))
                            ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                            ->whereNotNull('transactionNumber')
                            ->whereIn('transactionStatusId', [$paid, $used, $earn])
                            ->select(DB::raw('SUM(totalPrice) as revenue'))->pluck('revenue')[0];
                $dailySales[$i] = $revenue == null ? 0 : $revenue;

                $epicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                            ->whereDate('orderDate', date('Y-m-d', $currentDate))
                            ->where('paymentMethod', 'Epic Points')
                            ->whereNotNull('transactionNumber')
                            ->whereIn('transactionStatusId', [$paid, $used, $earn])
                            ->select(DB::raw('SUM(totalPrice) as revenue'))->pluck('revenue')[0];
                $dailyEpicSales[$i] = $epicRevenue == null ? 0 : $epicRevenue;

                $masayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                            ->whereDate('orderDate', date('Y-m-d', $currentDate))
                            ->where('paymentMethod', 'Masaya Points')
                            ->whereNotNull('transactionNumber')
                            ->whereIn('transactionStatusId', [$paid, $used, $earn])
                            ->select(DB::raw('SUM(totalPrice) as revenue'))->pluck('revenue')[0];
                $dailyMasayaSales[$i] = $masayaRevenue == null ? 0 : $masayaRevenue;

                $dailyBookingsReport[$i] = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                            ->whereDate('orderDate', date('Y-m-d', $currentDate))
                            ->whereIn('transactionStatusId', [$paid, $used, $earn])
                            ->get()->count();

                $dailyRoomCountReport[$i] = TransactionHotelDetail::whereDate('checkIn', date('Y-m-d', $currentDate))
                                        ->groupBy('transactionDealsId')
                                        ->whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used){
                                            $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                        })->get()->sum('count');

                $dailyRoomCountBookings[$i] = TransactionHotelDetail::whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used, $currentDate){
                                            $query->whereIn('transactionStatusId', [$paid, $earn, $used])
                                            ->where('orderDate',  date('Y-m-d', $currentDate));
                                        })->get()->sum('count');

                $days[$i] = date('M d', $currentDate);
                $i++;
            }

            return response()->json([
                'hotels' => $hotels,
                'hotelNames' => $hotelNames,
                'hotelSales' => $hotelSales,
                'active' => $active,
                'expiringThisMonth' => $expiringThisMonth,
                'expired' => $expired,
                'inactive' => $inactive,
                'leastHotel' => $leastHotel,
                'topHotel' => $topHotel,
                'leastCity' => $leastCity,
                'topCity' => $topCity,
                'leastCountry' => $leastCountry,
                'topCountry' => $topCountry,
                'totalRevenue' => $totalRevenue[0]['revenue'],
                'totalBookings' => $totalBookings,
                'totalRoomCount' => $totalRoomCount,
                'annualRevenue' => $annualRevenue[0]['revenue'],
                'annualEpicRevenue' => $annualEpicRevenue[0]['revenue'],
                'annualMasayaRevenue' => $annualMasayaRevenue[0]['revenue'],
                'annualBookings' => $annualBookings,
                'annualRoomCount' => $annualRoomCount,
                'monthlyRevenue' =>  $monthlyRevenue[0]['revenue'],   
                'monthlyEpicRevenue' =>  $monthlyEpicRevenue[0]['revenue'], 
                'monthlyMasayaRevenue' =>  $monthlyMasayaRevenue[0]['revenue'],
                'monthlyRoomCount' => $monthlyRoomCount,
                'monthlyBookings' => $monthlyBookings,
                'months' => $months,
                'monthlySales' => $monthlySales,
                'monthlyEpicSales' => $monthlyEpicSales,
                'monthlyMasayaSales' => $monthlyMasayaSales,
                'dailyRevenue' => $dailyRevenue[0]['revenue'],
                'dailyEpicRevenue' => $dailyEpicRevenue[0]['revenue'],
                'dailyMasayaRevenue' => $dailyMasayaRevenue[0]['revenue'],
                'dailyBookings' => $dailyBookings,
                'dailyRoomCount' => $dailyRoomCount,
                'dailyGuest' => $dailyGuest,
                'dailySales' => $dailySales,
                'dailyEpicSales' => $dailyEpicSales,
                'dailyMasayaSales' => $dailyMasayaSales,
                'dailyBookingsReport' => $dailyBookingsReport,
                'dailyRoomCountReport' => $dailyRoomCountReport,
                'dailyRoomCountBookings' => $dailyRoomCountBookings,
                'days' => $days,
                
            ],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getHotelRoomDataById(Request $request, $id)
    {
        try {

            
            $hotelSales = TransactionHotelDetail::where('hotelId', $id)->sum('count');

            $year = date('Y');
            $month = date('m');
            
            $cancelled = TransactionStatus::cancelled();
            $cancelledByMasaya = TransactionStatus::cancelledByMasaya();
            $paid = TransactionStatus::paid();
            $used = TransactionStatus::used();
            $earn = TransactionStatus::earn();
            $totalRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $totalBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->get()->count();

            $totalRoomCount = TransactionHotelDetail::where('hotelId', $id)
                            ->whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used){
                                $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                            })->get()->sum('count');

            $dailyRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                            $query->where('hotelId', $id);
                        })
                        ->whereDate('orderDate', date('Y-m-d'))
                        ->whereNotNull('transactionNumber')
                        ->whereIn('transactionStatusId', [$paid, $used, $earn])
                        ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                        ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $dailyEpicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                            $query->where('hotelId', $id);
                        })
                        ->whereDate('orderDate', date('Y-m-d'))
                        ->whereNotNull('transactionNumber')
                        ->whereIn('transactionStatusId', [$paid, $used, $earn])
                        ->where('paymentMethod', 'Epic Points')
                        ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $dailyMasayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                            $query->where('hotelId', $id);
                        })
                        ->whereDate('orderDate', date('Y-m-d'))
                        ->whereNotNull('transactionNumber')
                        ->whereIn('transactionStatusId', [$paid, $used, $earn])
                        ->where('paymentMethod', 'Masaya Points')
                        ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $dailyBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                            $query->where('hotelId', $id);
                        })
                        ->whereDate('orderDate', date('Y-m-d'))
                        ->get()->count();

            $dailyGuest = TransactionHotelDetail::whereDate('checkIn', date('Y-m-d'))->where('hotelId', $id)->groupBy('transactionDealsId')->whereHas('transactionDeal.transaction', function($query) use ($paid, $used, $earn){
                            $query->whereIn('transactionStatusId', [$paid, $used, $earn]);
                        })->get()->count();
            $dailyRoomCount = TransactionHotelDetail::where('hotelId', $id)->where('checkIn', date('Y-m-d'))->orWhere('checkOut', date('Y-m-d'))->groupBy('transactionDealsId')->select(DB::raw('SUM(count) as roomCount'))
                        ->whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used){
                            $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                        })->get()->sum('count');
            // $dailyRoomCount = Room::where('status', 1)->where('date', date('Y-m-d'))->where('hotelId', $id)->select(DB::raw('SUM(availability) as roomCount'))->get('roomCount');

            $monthlyRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->whereYear('orderDate', $year)
                                ->whereMonth('orderDate', $month)
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $monthlyEpicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->whereYear('orderDate', $year)
                                ->whereMonth('orderDate', $month)
                                ->where('paymentMethod', 'Epic Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $monthlyMasayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->whereYear('orderDate', $year)
                                ->whereMonth('orderDate', $month)
                                ->where('paymentMethod', 'Masaya Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $monthlyBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->whereYear('orderDate', $year)
                                ->whereMonth('orderDate', $month)
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->get()->count();

            // $monthlyRoomCount = Room::where('status', 1)->where('date', '>=', date('Y-m-d'))->whereYear('date', $year)->whereMonth('date', $month)->where('hotelId', $id)->select(DB::raw('SUM(availability) as roomCount'))->get('roomCount');
            $monthlyRoomCount = TransactionHotelDetail::where('hotelId', $id)->whereMonth('checkIn', $month)
                                ->whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used){
                                    $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                })->get()->sum('count');

            $annualRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->whereYear('orderDate', $year)
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $annualEpicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->whereYear('orderDate', $year)
                                ->where('paymentMethod', 'Epic Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $annualMasayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->whereYear('orderDate', $year)
                                ->where('paymentMethod', 'Masaya Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $annualBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->whereYear('orderDate', $year)
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->get()->count();
            
            // $annualRoomCount = TransactionHotelDetail::whereHas('transactionDeal.transaction', function($query) use ($year){
            //                         $query ->whereYear('orderDate', $year);
            //                     })->where('hotelId', $id)->select(DB::raw('SUM(count) as roomCount'))->get('roomCount');

            // $annualRoomCount = Room::where('status', 1)->where('date', '>=', date('Y-m-d'))->whereYear('date', $year)->where('hotelId', $id)->select(DB::raw('SUM(availability) as roomCount'))->get('roomCount');
            $annualRoomCount = TransactionHotelDetail::where('hotelId', $id)->whereYear('checkIn', $year)
                                ->whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used){
                                    $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                })->get()->sum('count');

            $currentMonth = date('n');
            $months = [];
            for($i = 1; $i<=$currentMonth; $i++) {
                $indexPadded = sprintf("%02d", $i);
                // $roomMonthlyNewCount[$i-1] = Room::whereYear('created_at',date('Y'))->whereMonth('created_at',$indexPadded)->sum('availability');
                $monthlySales[$i-1] = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                        $query->where('hotelId', $id);
                                    })
                                    ->where('orderDate', '<=', date('Y-' .$indexPadded. '-t'))
                                    ->where('orderDate', '>=', date('Y-' .$indexPadded. '-01'))
                                    ->whereNotNull('transactionNumber')
                                    ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                    ->sum('totalPrice');
                $monthlyEpicSales[$i-1] = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->where('orderDate', '<=', date('Y-' .$indexPadded. '-t'))
                                ->where('orderDate', '>=', date('Y-' .$indexPadded. '-01'))
                                ->whereNotNull('transactionNumber')
                                ->where('paymentMethod', 'Epic Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->sum('totalPrice');

                $monthlyMasayaSales[$i-1] = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                                ->where('orderDate', '<=', date('Y-' .$indexPadded. '-t'))
                                ->where('orderDate', '>=', date('Y-' .$indexPadded. '-01'))
                                ->whereNotNull('transactionNumber')
                                ->where('paymentMethod', 'Masaya Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->sum('totalPrice');
                $months[$i-1] = date("M", mktime(0, 0, 0, $indexPadded, 10));;
            }

            $i = 0;
            for ($currentDate = strtotime($request->post('startDate')); $currentDate <= strtotime($request->post('endDate')); $currentDate += (86400)) 
            {
                $revenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                $query->where('hotelId', $id);
                            })
                            ->whereDate('orderDate', date('Y-m-d', $currentDate))
                            ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                            ->whereNotNull('transactionNumber')
                            ->whereIn('transactionStatusId', [$paid, $used, $earn])
                            ->select(DB::raw('SUM(totalPrice) as revenue'))->pluck('revenue')[0];
                $dailySales[$i] = $revenue == null ? 0 : $revenue;

                $epicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                            })
                            ->whereDate('orderDate', date('Y-m-d', $currentDate))
                            ->where('paymentMethod', 'Epic Points')
                            ->whereNotNull('transactionNumber')
                            ->whereIn('transactionStatusId', [$paid, $used, $earn])
                            ->select(DB::raw('SUM(totalPrice) as revenue'))->pluck('revenue')[0];
                $dailyEpicSales[$i] = $epicRevenue == null ? 0 : $epicRevenue;

                $masayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                $query->where('hotelId', $id);
                            })
                            ->whereDate('orderDate', date('Y-m-d', $currentDate))
                            ->where('paymentMethod', 'Masaya Points')
                            ->whereNotNull('transactionNumber')
                            ->whereIn('transactionStatusId', [$paid, $used, $earn])
                            ->select(DB::raw('SUM(totalPrice) as revenue'))->pluck('revenue')[0];
                $dailyMasayaSales[$i] = $masayaRevenue == null ? 0 : $masayaRevenue;

                $dailyBookingsReport[$i] = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) use ($id){
                                    $query->where('hotelId', $id);
                                })
                            ->whereDate('orderDate', date('Y-m-d', $currentDate))
                            ->whereIn('transactionStatusId', [$paid, $used, $earn])
                            ->get()->count();

                $dailyRoomCountReport[$i] = TransactionHotelDetail::where('hotelId', $id)->whereDate('checkIn', date('Y-m-d', $currentDate))
                                        ->groupBy('transactionDealsId')
                                        ->whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used){
                                            $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                        })->get()->sum('count');

                $dailyRoomCountBookings[$i] = TransactionHotelDetail::where('hotelId', $id)->whereHas('transactionDeal.transaction', function($query) use ($paid, $earn, $used, $currentDate){
                                            $query->whereIn('transactionStatusId', [$paid, $earn, $used])
                                            ->where('orderDate',  date('Y-m-d', $currentDate));
                                        })->get()->sum('count');

                $days[$i] = date('M d', $currentDate);
                $i++;
            }

            return response()->json([
                'totalRevenue' => $totalRevenue[0]['revenue'],
                'totalBookings' => $totalBookings,
                'totalRoomCount' => $totalRoomCount,
                'annualRevenue' => $annualRevenue[0]['revenue'],
                'annualEpicRevenue' => $annualEpicRevenue[0]['revenue'],
                'annualMasayaRevenue' => $annualMasayaRevenue[0]['revenue'],
                'annualBookings' => $annualBookings,
                'annualRoomCount' => $annualRoomCount,
                'monthlyRevenue' =>  $monthlyRevenue[0]['revenue'],
                'monthlyEpicRevenue' =>  $monthlyEpicRevenue[0]['revenue'], 
                'monthlyMasayaRevenue' =>  $monthlyMasayaRevenue[0]['revenue'],
                'monthlyRoomCount' => $monthlyRoomCount,
                'monthlyBookings' => $monthlyBookings,
                'months' => $months,
                'monthlySales' => $monthlySales,
                'monthlyEpicSales' => $monthlyEpicSales,
                'monthlyMasayaSales' => $monthlyMasayaSales,
                'dailyRevenue' => $dailyRevenue[0]['revenue'],
                'dailyEpicRevenue' => $dailyEpicRevenue[0]['revenue'],
                'dailyMasayaRevenue' => $dailyMasayaRevenue[0]['revenue'],
                'dailyBookings' => $dailyBookings,
                'dailyGuest' => $dailyGuest,
                'dailyRoomCount' => $dailyRoomCount,
                'dailySales' => $dailySales,
                'dailyEpicSales' => $dailyEpicSales,
                'dailyMasayaSales' => $dailyMasayaSales,
                'dailyBookingsReport' => $dailyBookingsReport,
                'dailyRoomCountReport' => $dailyRoomCountReport,
                'dailyRoomCountBookings' => $dailyRoomCountBookings,
                'days' => $days,
                
            ],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getTourDashboardData(Request $request)
    {
        try {
            $paid = TransactionStatus::paid();
            $earn = TransactionStatus::earn();
            $used = TransactionStatus::used();
            $year = date('Y');
            $month = date('m');

            $topTours = TravelPackage::with('voucher')
                        ->whereHas('transactionTravelPackageDetail.transactionDeal.transaction', function($transaction) use ($paid, $earn, $used){
                            $transaction->whereIn('transactionStatusId', [$paid, $earn, $used]);
                        })->get();
            $topToursId = $topTours->pluck('id');
            
            for($x=0; $x<count($topTours); $x++){
                $tourSale = TransactionTravelPackageDetail::where('travelPackageId', $topTours[$x]['id'])->groupBy('transactionDealsId')
                                ->whereHas('transactionDeal.transaction', function($transaction) use ($paid, $earn, $used){
                                    $transaction->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                })->get()->sum('count');

                $topTours[$x]['sale'] = $tourSale;
            }
            $topTours = $topTours->sortByDesc('sale');
            $topTours = $topTours->values();

            $leastTours = TravelPackage::whereNotIn('id', $topToursId)->with('voucher')
                                ->whereHas('transactionTravelPackageDetail.transactionDeal.transaction', function($transaction) use ($paid, $earn, $used){
                                    $transaction->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                })->get();
            
            $leastToursId = $leastTours->pluck('id');
            for($x=0; $x<count($leastTours); $x++){
                $tourSale = TransactionTravelPackageDetail::where('travelPackageId', $leastTours[$x]['id'])->groupBy('transactionDealsId')
                                ->whereHas('transactionDeal.transaction', function($transaction) use ($paid, $earn, $used){
                                    $transaction->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                })->get()->sum('count');

                $leastTours[$x]['sale'] = $tourSale;
            }
            $leastTours = $leastTours->sortBy('sale');
            $leastTours = $leastTours->values();

            if(count($leastTours) < 10){
                $diff = 10 - count($leastTours);

                $additionalTours = TravelPackage::with('voucher')->whereNotIn('id', $topToursId)
                                ->whereNotIn('id', $leastToursId)->limit($diff)->get();

                foreach($additionalTours as $additionalTour){
                    $additionalTour->sale = 0;
                    $leastTours->push($additionalTour);
                }
            }

            $voucherCities = Voucher::groupBy('city')->get();
            $voucherCitiesCity = $voucherCities->pluck('city');
            $x = 0;
            foreach($voucherCitiesCity as $city){
                $cityTravelPackageIds = Voucher::where('city', $city)->with('travelPackage')->get()->pluck('travelPackage.id');
                $cityBookings = TransactionTravelPackageDetail::whereIn('travelPackageId', $cityTravelPackageIds)
                                ->whereHas('transactionDeal.transaction', function($transaction) use ($paid, $earn, $used){
                                    $transaction->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                })
                                ->select(DB::raw('COUNT(distinct transactionDealsId) as bookings'))
                                ->get()->sum('bookings');
                $voucherCities[$x]['bookings'] = $cityBookings;
                $x++;
            }

            // Sort
            $topCities = $voucherCities->sortByDesc('bookings');
        
            // Reindex the collection to remove the original keys
            $topCities = $topCities->take(10)->values();
            
            $leastCities = $voucherCities->sortBy('bookings');
            $leastCities = $leastCities->take(10)->values();

            $voucherCountries = Voucher::groupBy('country')->get();
            $voucherCountriesCountry = $voucherCountries->pluck('country');
            $x = 0;
            foreach($voucherCountriesCountry as $country){
                $countryTravelPackageIds = Voucher::where('country', $country)->with('travelPackage')->get()->pluck('travelPackage.id');
                $countryBookings = TransactionTravelPackageDetail::whereIn('travelPackageId', $countryTravelPackageIds)
                                ->whereHas('transactionDeal.transaction', function($transaction) use ($paid, $earn, $used){
                                    $transaction->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                })
                                ->select(DB::raw('COUNT(distinct transactionDealsId) as bookings'))
                                ->get()->sum('bookings');
                $voucherCountries[$x]['bookings'] = $countryBookings;
                $x++;
            }

            // Sort
            $topCountries = $voucherCountries->sortByDesc('bookings');
        
            // Reindex the collection to remove the original keys
            $topCountries = $topCountries->take(10)->values();
            
            $leastCountries = $voucherCountries->sortBy('bookings');
            $leastCountries = $leastCountries->take(10)->values();

            $totalVouchers = Voucher::whereHas('travelPackage')->get()->count();
            $activeVouchers = Voucher::whereHas('travelPackage')->where('status', 1)->get()->count();
            $inactiveVouchers= Voucher::whereHas('travelPackage')->where('status', 0)->get()->count();

            $totalTourVouchersSold = TransactionTravelPackageDetail::whereHas('transactionDeal.transaction', function($transaction) use ($paid, $earn, $used){
                                        $transaction->whereIn('transactionStatusId', [$paid, $earn, $used]);
                                    })->groupBy('transactionDealsId')->get()->sum('count');
            
            $totalRevenue = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->get()->sum('totalPrice');

            $totalBookings = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->get()->count();
            
            $dailyRevenue = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->where('orderDate', date('Y-m-d'))
                                ->get()->sum('totalPrice'); // using total price to get the merchant's currency 

            $dailyEpicRevenue = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->where('paymentMethod', 'Epic Points')
                                ->where('orderDate', date('Y-m-d'))
                                ->get()->sum('amountPaid');

            $dailyMasayaRevenue = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->where('paymentMethod', 'Masaya Points')
                                ->where('orderDate', date('Y-m-d'))
                                ->get()->sum('amountPaid');

            $dailyBookings = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->where('orderDate', date('Y-m-d'))
                                ->get()->count();
            
            $dailyTourVouchersSold = TransactionTravelPackageDetail::whereHas('transactionDeal.transaction', function($transaction) use ($paid, $earn, $used){
                                    $transaction->whereIn('transactionStatusId', [$paid, $earn, $used])->where('orderDate', date('Y-m-d'));
                                })->groupBy('transactionDealsId')->get()->sum('count');

            $monthlyRevenue = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->whereMonth('orderDate', $month)
                                ->get()->sum('totalPrice'); // using total price to get the merchant's currency 
                            
            $monthlyEpicRevenue = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->where('paymentMethod', 'Epic Points')
                                ->whereMonth('orderDate', $month)
                                ->get()->sum('amountPaid');

            $monthlyMasayaRevenue = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->where('paymentMethod', 'Masaya Points')
                                ->whereMonth('orderDate', $month)
                                ->get()->sum('amountPaid');

            $monthlyBookings = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->whereMonth('orderDate', $month)
                                ->get()->count();
            
            $monthlyTourVouchersSold = TransactionTravelPackageDetail::whereHas('transactionDeal.transaction', function($transaction) use ($paid, $earn, $used, $month){
                                    $transaction->whereIn('transactionStatusId', [$paid, $earn, $used])->whereMonth('orderDate', $month);
                                })->groupBy('transactionDealsId')->get()->sum('count');

            $annualRevenue = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->whereYear('orderDate', $year)
                                ->get()->sum('totalPrice'); // using total price to get the merchant's currency 
                            
            $annualEpicRevenue = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->where('paymentMethod', 'Epic Points')
                                ->whereYear('orderDate', $year)
                                ->get()->sum('amountPaid');

            $annualMasayaRevenue = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->where('paymentMethod', 'Masaya Points')
                                ->whereYear('orderDate', $year)
                                ->get()->sum('amountPaid');

            $annualBookings = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->whereYear('orderDate', $year)
                                ->get()->count();
            
            $annualTourVouchersSold = TransactionTravelPackageDetail::whereHas('transactionDeal.transaction', function($transaction) use ($paid, $earn, $used, $year){
                                    $transaction->whereIn('transactionStatusId', [$paid, $earn, $used])->whereYear('orderDate', $year);
                                })->groupBy('transactionDealsId')->get()->sum('count');

            $currentMonth = date('n');
            $months = [];
            for($i = 1; $i<=$currentMonth; $i++) {
                $indexPadded = sprintf("%02d", $i);
                $monthlySales[$i-1] = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                    ->where('orderDate', '<=', date('Y-' .$indexPadded. '-t'))
                                    ->where('orderDate', '>=', date('Y-' .$indexPadded. '-01'))
                                    ->whereNotNull('transactionNumber')
                                    ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                    ->sum('totalPrice');

                $monthlyEpicSales[$i-1] = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->where('orderDate', '<=', date('Y-' .$indexPadded. '-t'))
                                ->where('orderDate', '>=', date('Y-' .$indexPadded. '-01'))
                                ->whereNotNull('transactionNumber')
                                ->where('paymentMethod', 'Epic Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->sum('amountPaid');

                $monthlyMasayaSales[$i-1] = Transaction::whereHas('transactionDeal.transactionHotelDetail')
                                ->where('orderDate', '<=', date('Y-' .$indexPadded. '-t'))
                                ->where('orderDate', '>=', date('Y-' .$indexPadded. '-01'))
                                ->whereNotNull('transactionNumber')
                                ->where('paymentMethod', 'Masaya Points')
                                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                                ->sum('amountPaid');

                $months[$i-1] = date("M", mktime(0, 0, 0, $indexPadded, 10));;
            }

            $i = 0;
            for ($currentDate = strtotime($request->post('startDate')); $currentDate <= strtotime($request->post('endDate')); $currentDate += (86400)) 
            {
                $dailyRevenueGraph[$i] = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                                ->where('orderDate', date('Y-m-d', $currentDate))
                                ->get()->sum('totalPrice'); // using total price to get the merchant's currency 

                $dailyEpicRevenueGraph[$i] = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->where('paymentMethod', 'Epic Points')
                                ->where('orderDate', date('Y-m-d', $currentDate))
                                ->get()->sum('amountPaid');

                $dailyMasayaRevenueGraph[$i] = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->where('paymentMethod', 'Masaya Points')
                                ->where('orderDate', date('Y-m-d', $currentDate))
                                ->get()->sum('amountPaid');

                $dailyBookingsGraph[$i] = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                                ->whereIn('transactionStatusId', [$paid, $earn, $used])
                                ->where('orderDate', date('Y-m-d', $currentDate))
                                ->get()->count();

                $dailyTourVouchersSoldGraph[$i] = TransactionTravelPackageDetail::whereHas('transactionDeal.transaction', function($transaction) use ($paid, $earn, $used, $currentDate){
                                    $transaction->whereIn('transactionStatusId', [$paid, $earn, $used])->where('orderDate', date('Y-m-d', $currentDate));
                                })->groupBy('transactionDealsId')->get()->sum('count');

                $days[$i] = date('M d', $currentDate);
                $i++;
            }

            return response()->json([
                'topTours' => $topTours,
                'topToursId' => $topToursId,
                'leastTours' => $leastTours,
                'totalTourVouchersSold' => $totalTourVouchersSold,
                'totalRevenue' => $totalRevenue,
                'totalBookings' => $totalBookings,
                'dailyRevenue' => $dailyRevenue,
                'dailyEpicRevenue' => $dailyEpicRevenue,
                'dailyMasayaRevenue' => $dailyMasayaRevenue,
                'dailyBookings' => $dailyBookings,
                'dailyTourVouchersSold' => $dailyTourVouchersSold,
                'monthlyRevenue' => $monthlyRevenue,
                'monthlyEpicRevenue' => $monthlyEpicRevenue,
                'monthlyMasayaRevenue' => $monthlyMasayaRevenue,
                'monthlyBookings' => $monthlyBookings,
                'monthlyTourVouchersSold' => $monthlyTourVouchersSold,
                'annualRevenue' => $annualRevenue,
                'annualEpicRevenue' => $annualEpicRevenue,
                'annualMasayaRevenue' => $annualMasayaRevenue,
                'annualBookings' => $annualBookings,
                'annualTourVouchersSold' => $annualTourVouchersSold,
                'months' => $months,
                'monthlySales' => $monthlySales,
                'monthlyEpicSales' => $monthlyEpicSales,
                'monthlyMasayaSales' => $monthlyMasayaSales,
                'dailyRevenueGraph' => $dailyRevenueGraph,
                'dailyEpicRevenueGraph' => $dailyEpicRevenueGraph,
                'dailyMasayaRevenueGraph' => $dailyMasayaRevenueGraph,
                'dailyBookingsGraph' => $dailyBookingsGraph,
                'dailyTourVouchersSoldGraph' => $dailyTourVouchersSoldGraph,
                'days' => $days,
                'topCities' => $topCities,
                'leastCities' => $leastCities,
                'topCountries' => $topCountries,
                'leastCountries' => $leastCountries,
                'totalVouchers' => $totalVouchers,
                'activeVouchers' => $activeVouchers,
                'inactiveVouchers' => $inactiveVouchers
            ],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
