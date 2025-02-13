<?php

namespace Modules\Dashboard\Livewire;

use Livewire\Component;

class TourPackageDashboard extends Component
{
    public function render()
    {

        $data = [
            'stat_cards' => $this->getStatData(),
            'report_cards' => $this->getReportData()
        ];

        return view('dashboard::livewire.tour-package-dashboard', compact('data'));
    }

    public function getStatData()
    {
        return [
            [
                'label' => 'Total Revenue',
                'value' => 0
            ],
            [
                'label' => 'Total Bookings',
                'value' => 0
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
