<?php

namespace Modules\Dashboard\Livewire;

use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Services\MasayaServices;
use Asantibanez\LivewireCharts\Models\ColumnChartModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Modules\Dashboard\Facades\Dashboard;
use Modules\Dashboard\Services\DashboardService;

class HotelDashboard extends Component
{
    public $dateRange = '';
    public $graphDateRange = '';

    public $filterDuration = [
        ['label' => 'Custom Date', 'value' => 'custom'],
        ['label' => 'Show All', 'value' => 'all'],
        ['label' => 'This Day', 'value' => 'daily'],
        ['label' => 'This Week', 'value' => 'weekly'],
        ['label' => 'This Month', 'value' => 'monthly'],
        ['label' => 'This Year', 'value' => 'yearly'],
    ];


    public $columnChartModel;

    public $filter = [
      'duration' => 'all',
    ];

    public function mount(){
        $this->initialGraphDateRange();

    }


    public function render()
    {


        $data = [
            'stat_cards' => $this->getStatData(),
            'report_cards' => $this->getReportData(),
            'dailySales' => Dashboard::getDailyRevenue($this->filter,$this->graphDateRange),
            'dailyEpicSales' => Dashboard::getDailyRevenue($this->filter,$this->graphDateRange,['Masaya Points']),
            'dailyMasayaSales' => Dashboard::getDailyRevenue($this->filter,$this->graphDateRange,['Epic Points']),
            'days' => $this->getDays()
        ];

        return view('dashboard::livewire.hotel-dashboard', compact('data'));
    }

    public function getDays()
    {
        [$startDate, $endDate] = explode(' - ', $this->graphDateRange);

        $startDate = Carbon::createFromFormat('m/d/Y', $startDate);
        $endDate = Carbon::createFromFormat('m/d/Y', $endDate);

        $days = [];

        while ($startDate->lte($endDate)) {
            $days[] = $startDate->format('M j');
            $startDate->addDay();
        }

        return $days;
    }

    public function setFilterDuration($duration)
    {
        $this->setFilter('duration', $duration);
    }

    public function setFilter($filter,$value)
    {
        $this->filter[$filter] = $value;
    }

    public function initialGraphDateRange(){
        if (empty($this->graphDateRange)) {
            $startDate = date('m/d/Y', strtotime('-7 days today'));
            $endDate = date('m/d/Y', strtotime('-1 day today'));
            $this->graphDateRange = "$startDate - $endDate";
        }


    }

    public function updateDateRange($dateRange)
    {
        $this->dateRange = $dateRange;
    }
    public function getStatData()
    {

        return [
            [
                'label' => 'Total Revenue',
                'value' => (new MasayaServices())->convert((double)Dashboard::getTotalRevenue($this->filter,$this->dateRange))
            ],
            [
                'label' => 'Total Bookings',
                'value' => Dashboard::getTotalBookings($this->filter,$this->dateRange)
            ],
            [
                'label' => 'Total Room/Night',
                'value' => 0
            ],
            [
                'label' => 'Transactions',
                'value' => Dashboard::getTotalTransactions($this->filter,$this->dateRange)
            ],
            [
                'label' => 'Masaya Points Purchased',
                'value' => number_format(Dashboard::getTotalMasayaPointPurchased($this->filter,$this->dateRange))
            ],
            [
                'label' => 'Epic Points Purchased',
                'value' => 0
            ],

        ];
    }

    private function getReportData()
    {
        return [
            [
                'label' => 'Daily Reports',
                'data' => [
                    [
                        'label' => 'Revenue',
                        'value' => 0
                    ],
                    [
                        'label' => 'Bookings',
                        'value' => 0
                    ],
                    [
                        'label' => 'Room Nights',
                        'value' => 0
                    ]
                ]
            ],
            [
                'label' => 'Monthly Reports',
                'data' => [
                    [
                        'label' => 'Revenue',
                        'value' => 0
                    ],
                    [
                        'label' => 'Bookings',
                        'value' => 0
                    ],
                    [
                        'label' => 'Room Nights',
                        'value' => 0
                    ]
                ]
            ],
        ];
    }
}
