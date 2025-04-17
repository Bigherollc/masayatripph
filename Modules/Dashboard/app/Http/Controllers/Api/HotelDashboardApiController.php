<?php

namespace Modules\Dashboard\Http\Controllers\Api;

use App\Services\MasayaServices;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Modules\Dashboard\Facades\Dashboard;

class HotelDashboardApiController
{
    public function getStatData(Request $request)
    {
        return [
            [
                'label' => 'Total Revenue',
                'value' => number_format(Dashboard::getTotalRevenue($request->input('filter_by'),$request->input('date_range')),2),
            ],
            [
                'label' => 'Total Bookings',
                'value' => Dashboard::getTotalBookings($request->input('filter_by'),$request->input('date_range'))
            ],
            // [
            //     'label' => 'Total Room/Night',
            //     'value' => 0
            // ],
            [
                'label' => 'Transactions',
                'value' => Dashboard::getTotalTransactions($request->input('filter_by'),$request->input('date_range'))
            ],
            [
                'label' => 'Masaya Points Purchased',
                'value' => number_format(Dashboard::getTotalMasayaPointPurchased($request->input('filter_by'),$request->input('date_range')))
            ],
            // [
            //     'label' => 'Epic Points Purchased',
            //     'value' => 0
            // ],
        ];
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
