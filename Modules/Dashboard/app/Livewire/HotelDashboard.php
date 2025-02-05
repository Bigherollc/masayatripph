<?php

namespace Modules\Dashboard\Livewire;

use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Services\MasayaServices;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class HotelDashboard extends Component
{
    public $dateRange;

    public function render()
    {

        $data = [
            'stat_cards' => $this->getStatData(),
            'report_cards' => $this->getReportData()
        ];

        return view('dashboard::livewire.hotel-dashboard', compact('data'));
    }

    public function getStatData()
    {
        $paid = TransactionStatus::paid();
        $used = TransactionStatus::used();
        $earn = TransactionStatus::earn();

        $totalRevenue = Transaction::whereHas('transactionDeal.transactionHotelDetail')
            ->whereNotNull('transactionNumber')
            ->whereIn('transactionStatusId', [$paid, $used, $earn])
            ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
            ->select(DB::raw('SUM(totalPrice) as revenue'))->first();

        $totalBookings = Transaction::query()
            ->whereHas('transactionDeal.transactionHotelDetail')
            ->whereIn('transactionStatusId', [$paid, $used, $earn])
            ->get()->count();

        return [
            [
                'label' => 'Total Revenue',
                'value' => (new MasayaServices())->convert((double) $totalRevenue->revenue)
            ],
            [
                'label' => 'Total Bookings',
                'value' => $totalBookings
            ],
            [
                'label' => 'Total Room/Night',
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
