<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class MasayaReportExport implements FromCollection, WithHeadings
{
    protected $granularity;
    protected $startDate;
    protected $endDate;

    public function __construct($granularity, $startDate, $endDate)
    {
        $this->granularity = $granularity;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $start = Carbon::parse($this->startDate)->startOfDay();
        $end = Carbon::parse($this->endDate)->endOfDay();

        $query = Transaction::query()
            ->whereBetween('orderDate', [$start, $end]);

        // Apply granularity-based aggregation
        switch ($this->granularity) {
            case 'monthly':
                $query->selectRaw('DATE_FORMAT(orderDate, "%Y-%m") as period, COUNT(id) as bookings, SUM(totalPrice) as revenue');
                break;

            case 'yearly':
                $query->selectRaw('YEAR(orderDate) as period, COUNT(id) as bookings, SUM(totalPrice) as revenue');
                break;

            default: // daily
                $query->selectRaw('DATE(orderDate) as period, COUNT(id) as bookings, SUM(totalPrice) as revenue');
                break;
        }

        $query->groupBy('period');

        $data = $query->get();

        // Safety: show message if no results
        if ($data->isEmpty()) {
            return collect([['No data found in the selected range']]);
        }

        return $data;
    }

    public function headings(): array
    {
        return ['Period', 'Bookings', 'Revenue'];
    }
}
