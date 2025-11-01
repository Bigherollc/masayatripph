<?php

namespace Modules\Dashboard\Http\Controllers\Api;

use App\Services\MasayaServices;
use App\Models\Voucher;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Modules\Dashboard\Facades\Dashboard;

class HotelDashboardApiController
{
    public function getStatData(Request $request, $type)
{
    $filterBy   = $request->input('filter_by');
    $dateRange  = $request->input('date_range');

    return response()->json([
        [
            'key' => 'total_revenue',
            'value' => number_format(Dashboard::getTotalRevenue($filterBy, $dateRange, $type), 2),
        ],
        [
            'key' => 'total_bookings',
            'value' => Dashboard::getTotalBookings($filterBy, $dateRange, $type)
        ],
        [
            'key' => 'masaya_points_revenue',
            'value' => number_format(Dashboard::getTotalMasayaPointPurchased($filterBy, $dateRange, $type))
        ],

        // 🔥 NEW SWITCH FOR HOTEL / TRAVEL / DINING
        [
            'key' => $type === 'hotel'
                ? 'total_transactions'
                : ($type === 'dining'
                    ? 'total_dining_transactions'
                    : 'active_bookings'),

            'value' => $type === 'hotel'
                ? Dashboard::getTotalTransactions($filterBy, $dateRange)
                : ($type === 'dining'
                    ? \App\Models\TransactionDiningDetails::whereHas('transactionDeals')
                        ->when($dateRange, function ($q) use ($dateRange) {
                            $q->whereBetween('created_at', $dateRange);
                        })
                        ->count()
                    : Voucher::whereHas('travelPackage')
                        ->where('status', 1)
                        ->count()
                ),
        ],
    ]);
}

    public function getGraphData(Request $request)
    {
        return [
            'labels' => $this->getDatesArray($request->input('filter_by')),
            'data' => [
                'revenue' => Dashboard::getDailyRevenue($request->input('filter_by')),
            ]
        ];
    }

    public function getDatesArray($monthOption = 'this_month')
    {
        // Determine the start and end dates based on the selected option
        if ($monthOption === 'last_month') {
            $startDate = Carbon::now()->subMonthNoOverflow()->startOfMonth();
            $endDate = Carbon::now()->subMonthNoOverflow()->endOfMonth();
        } else { // Default: This Month
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
        }

        // Generate an array of formatted dates
        $dates = collect(CarbonPeriod::create($startDate, $endDate))
            ->map(fn ($date) => $date->format('M d'))
            ->toArray();

        return $dates;
    }
}
