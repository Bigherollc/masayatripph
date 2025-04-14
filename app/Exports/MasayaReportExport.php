<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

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
        // Initialize the query builder for transactions
        $query = Transaction::whereBetween('orderDate', [$this->startDate, $this->endDate]);

        // Switch logic for different granularities (daily, monthly, yearly)
        switch ($this->granularity) {
            case 'monthly':
                $query->selectRaw('DATE_FORMAT(orderDate, "%Y-%m") as period, COUNT(*) as bookings, SUM(totalPrice) as revenue');
                $query->groupBy('period');
                break;

            case 'yearly':
                $query->selectRaw('YEAR(orderDate) as period, COUNT(*) as bookings, SUM(totalPrice) as revenue');
                $query->groupBy('period');
                break;

            case 'daily':
            default:
                $query->selectRaw('DATE(orderDate) as period, COUNT(*) as bookings, SUM(totalPrice) as revenue');
                $query->groupBy('period');
                break;
        }

        // Fetch the result
        return $query->get();
    }

    public function headings(): array
    {
        return ['Period', 'Bookings', 'Revenue'];
    }
}

