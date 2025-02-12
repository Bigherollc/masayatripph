<?php

namespace Modules\Dashboard\Livewire\Graph;

use Carbon\Carbon;
use Livewire\Component;

class MonthlyGraph extends Component
{
    public $chartKey = 0;
    public  $chartId = "chart";

    public $filterDuration = [
        ['label' => 'This Month', 'value' => 'thisMonth'],
        ['label' => 'Last Month', 'value' => 'lastMonth'],
    ];

    public $filter = [
        'duration' => 'thisMonth',
    ];

    public $dates = [];


    public function render()
    {


        $data = [
            'dates' => $this->generateDatesForMonth(),
            'sales' => [1,34,34,56,65,7,67,45,453,434,3],
            'chartKey' => $this->chartKey,
        ];
        return view('dashboard::components.monthly-graph', compact('data'));
    }

    public function setFilter($filter, $value)
    {
        $this->filter[$filter] = $value;

        $data = [
            'dates' => $this->generateDatesForMonth(),
            'sales' => [1,34,34,56,65,7,67,45,453,434,3]
        ];

        $this->dispatch("updateChartData-{$this->chartId}",$data);
    }


    public function setFilterDuration($duration)
    {
        $this->setFilter('duration', $duration);



    }

    public function generateDatesForMonth()
    {
        $dates = [];

        if ($this->filter['duration'] === 'lastMonth') {
            $startOfMonth = Carbon::now()->subMonth()->startOfMonth();
            $endOfMonth = Carbon::now()->subMonth()->endOfMonth();

        } else {
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();
        }

        for ($date = $startOfMonth; $date->lte($endOfMonth); $date->addDay()) {
            $dates[] = $date->format('M j');
        }

        return $dates;
    }
}
