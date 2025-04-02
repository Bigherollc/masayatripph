<?php

namespace Modules\Dashboard\Repositories;

use App\Models\Transaction;
use App\Models\TransactionHotelDetail;
use App\Models\TransactionStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardRepository
{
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

            $totalRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $totalBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->get()->count();

            $totalRoomCount = TransactionHotelDetail::where('hotelId', $id)
                ->whereHas('transactionDeal.transaction', function ($query) use ($paid, $earn, $used) {
                    $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                })->get()->sum('count');

            $dailyRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereDate('orderDate', date('Y-m-d'))
                ->whereNotNull('transactionNumber')
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $dailyEpicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereDate('orderDate', date('Y-m-d'))
                ->whereNotNull('transactionNumber')
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->where('paymentMethod', 'Epic Points')
                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $dailyMasayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereDate('orderDate', date('Y-m-d'))
                ->whereNotNull('transactionNumber')
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->where('paymentMethod', 'Masaya Points')
                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $dailyBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereDate('orderDate', date('Y-m-d'))
                ->get()->count();

            $dailyGuest = TransactionHotelDetail::whereDate('checkIn', date('Y-m-d'))->where('hotelId', $id)->groupBy('transactionDealsId')->whereHas('transactionDeal.transaction', function ($query) use ($paid, $used, $earn) {
                $query->whereIn('transactionStatusId', [$paid, $used, $earn]);
            })->get()->count();
            $dailyRoomCount = TransactionHotelDetail::where('hotelId', $id)->where('checkIn', date('Y-m-d'))->orWhere('checkOut', date('Y-m-d'))->groupBy('transactionDealsId')->select(DB::raw('SUM(count) as roomCount'))
                ->whereHas('transactionDeal.transaction', function ($query) use ($paid, $earn, $used) {
                    $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                })->get()->sum('count');
            // $dailyRoomCount = Room::where('status', 1)->where('date', date('Y-m-d'))->where('hotelId', $id)->select(DB::raw('SUM(availability) as roomCount'))->get('roomCount');

            $monthlyRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereYear('orderDate', $year)
                ->whereMonth('orderDate', $month)
                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $monthlyEpicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereYear('orderDate', $year)
                ->whereMonth('orderDate', $month)
                ->where('paymentMethod', 'Epic Points')
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $monthlyMasayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereYear('orderDate', $year)
                ->whereMonth('orderDate', $month)
                ->where('paymentMethod', 'Masaya Points')
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $monthlyBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereYear('orderDate', $year)
                ->whereMonth('orderDate', $month)
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->get()->count();

            // $monthlyRoomCount = Room::where('status', 1)->where('date', '>=', date('Y-m-d'))->whereYear('date', $year)->whereMonth('date', $month)->where('hotelId', $id)->select(DB::raw('SUM(availability) as roomCount'))->get('roomCount');
            $monthlyRoomCount = TransactionHotelDetail::where('hotelId', $id)->whereMonth('checkIn', $month)
                ->whereHas('transactionDeal.transaction', function ($query) use ($paid, $earn, $used) {
                    $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                })->get()->sum('count');

            $annualRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereYear('orderDate', $year)
                ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $annualEpicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereYear('orderDate', $year)
                ->where('paymentMethod', 'Epic Points')
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $annualMasayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->whereYear('orderDate', $year)
                ->where('paymentMethod', 'Masaya Points')
                ->whereIn('transactionStatusId', [$paid, $used, $earn])
                ->select(DB::raw('SUM(totalPrice) as revenue'))->get('revenue');

            $annualBookings = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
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
                ->whereHas('transactionDeal.transaction', function ($query) use ($paid, $earn, $used) {
                    $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                })->get()->sum('count');

            $currentMonth = date('n');
            $months = [];
            for ($i = 1; $i <= $currentMonth; $i++) {
                $indexPadded = sprintf('%02d', $i);
                // $roomMonthlyNewCount[$i-1] = Room::whereYear('created_at',date('Y'))->whereMonth('created_at',$indexPadded)->sum('availability');
                $monthlySales[$i - 1] = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                    $query->where('hotelId', $id);
                })
                    ->where('orderDate', '<=', date('Y-'.$indexPadded.'-t'))
                    ->where('orderDate', '>=', date('Y-'.$indexPadded.'-01'))
                    ->whereNotNull('transactionNumber')
                    ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                    ->sum('totalPrice');
                $monthlyEpicSales[$i - 1] = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                    $query->where('hotelId', $id);
                })
                    ->where('orderDate', '<=', date('Y-'.$indexPadded.'-t'))
                    ->where('orderDate', '>=', date('Y-'.$indexPadded.'-01'))
                    ->whereNotNull('transactionNumber')
                    ->where('paymentMethod', 'Epic Points')
                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                    ->sum('totalPrice');

                $monthlyMasayaSales[$i - 1] = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                    $query->where('hotelId', $id);
                })
                    ->where('orderDate', '<=', date('Y-'.$indexPadded.'-t'))
                    ->where('orderDate', '>=', date('Y-'.$indexPadded.'-01'))
                    ->whereNotNull('transactionNumber')
                    ->where('paymentMethod', 'Masaya Points')
                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                    ->sum('totalPrice');
                $months[$i - 1] = date('M', mktime(0, 0, 0, $indexPadded, 10));
            }

            $i = 0;
            for ($currentDate = strtotime($request->input('startDate')); $currentDate <= strtotime($request->input('endDate')); $currentDate += (86400)) {
                $revenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                    $query->where('hotelId', $id);
                })
                    ->whereDate('orderDate', date('Y-m-d', $currentDate))
                    ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
                    ->whereNotNull('transactionNumber')
                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                    ->select(DB::raw('SUM(totalPrice) as revenue'))->pluck('revenue')[0];
                $dailySales[$i] = $revenue == null ? 0 : $revenue;

                $epicRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                    $query->where('hotelId', $id);
                })
                    ->whereDate('orderDate', date('Y-m-d', $currentDate))
                    ->where('paymentMethod', 'Epic Points')
                    ->whereNotNull('transactionNumber')
                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                    ->select(DB::raw('SUM(totalPrice) as revenue'))->pluck('revenue')[0];
                $dailyEpicSales[$i] = $epicRevenue == null ? 0 : $epicRevenue;

                $masayaRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                    $query->where('hotelId', $id);
                })
                    ->whereDate('orderDate', date('Y-m-d', $currentDate))
                    ->where('paymentMethod', 'Masaya Points')
                    ->whereNotNull('transactionNumber')
                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                    ->select(DB::raw('SUM(totalPrice) as revenue'))->pluck('revenue')[0];
                $dailyMasayaSales[$i] = $masayaRevenue == null ? 0 : $masayaRevenue;

                $dailyBookingsReport[$i] = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) use ($id) {
                    $query->where('hotelId', $id);
                })
                    ->whereDate('orderDate', date('Y-m-d', $currentDate))
                    ->whereIn('transactionStatusId', [$paid, $used, $earn])
                    ->get()->count();

                $dailyRoomCountReport[$i] = TransactionHotelDetail::where('hotelId', $id)->whereDate('checkIn', date('Y-m-d', $currentDate))
                    ->groupBy('transactionDealsId')
                    ->whereHas('transactionDeal.transaction', function ($query) use ($paid, $earn, $used) {
                        $query->whereIn('transactionStatusId', [$paid, $earn, $used]);
                    })->get()->sum('count');

                $dailyRoomCountBookings[$i] = TransactionHotelDetail::where('hotelId', $id)->whereHas('transactionDeal.transaction', function ($query) use ($paid, $earn, $used, $currentDate) {
                    $query->whereIn('transactionStatusId', [$paid, $earn, $used])
                        ->where('orderDate', date('Y-m-d', $currentDate));
                })->get()->sum('count');

                $days[$i] = date('M d', $currentDate);
                $i++;
            }

            return [
                'totalRevenue' => $totalRevenue[0]['revenue'],
                'totalBookings' => $totalBookings,
                'totalRoomCount' => $totalRoomCount,
                'annualRevenue' => $annualRevenue[0]['revenue'],
                'annualEpicRevenue' => $annualEpicRevenue[0]['revenue'],
                'annualMasayaRevenue' => $annualMasayaRevenue[0]['revenue'],
                'annualBookings' => $annualBookings,
                'annualRoomCount' => $annualRoomCount,
                'monthlyRevenue' => $monthlyRevenue[0]['revenue'],
                'monthlyEpicRevenue' => $monthlyEpicRevenue[0]['revenue'],
                'monthlyMasayaRevenue' => $monthlyMasayaRevenue[0]['revenue'],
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

            ];
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
