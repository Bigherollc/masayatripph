<?php

namespace Modules\Dashboard\Services;

use App\Models\Transaction;
use App\Models\TransactionStatus;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;

class DashboardService
{
    public function getDateRange($filter, $dateRange)
    {
        $startDate = null;
        $endDate = Carbon::now();

        if ($filter['duration'] == 'custom' && !empty($dateRange)) {

            [$start, $end] = explode(' - ', $dateRange);
            $startDate = Carbon::createFromFormat('m/d/Y', trim($start))->startOfDay();
            $endDate = Carbon::createFromFormat('m/d/Y', trim($end))->endOfDay();

        } else {
            $dateRange = '';
            switch ($filter['duration']) {
                case 'daily':
                    $startDate = Carbon::now()->startOfDay();
                    break;
                case 'weekly':
                    $startDate = Carbon::now()->startOfWeek();
                    break;
                case 'monthly':
                    $startDate = Carbon::now()->startOfMonth();
                    break;
                case 'yearly':
                    $startDate = Carbon::now()->startOfYear();
                    break;
                case 'all':
                    $startDate = null;
                    $endDate = null;
                    break;
                default:
                    $startDate = null;
            }
        }

        return [$startDate, $endDate];
    }


    public function getTotalRevenue($filter, $dateRange)
    {
        [$startDate, $endDate] = $this->getDateRange($filter, $dateRange);

        return Transaction::whereHas('transactionDeal.transactionHotelDetail')
            ->whereNotNull('transactionNumber')
            ->whereIn('transactionStatusId', [
                TransactionStatus::paid(),
                TransactionStatus::used(),
                TransactionStatus::earn()
            ])
            ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
            ->when($startDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('updated_at', [$startDate, $endDate]);
            })
            ->sum('totalPrice');
    }


    public function getDailyRevenue($filter, $dateRange, $paymentMethods = [])
    {
        // Split the date range into start and end dates
        [$startDate, $endDate] = explode(' - ', $dateRange);

        // Convert the date strings into Carbon instances
        $startDate = Carbon::createFromFormat('m/d/Y', $startDate);
        $endDate = Carbon::createFromFormat('m/d/Y', $endDate);

        // Calculate the number of days in the range
        $daysInRange = $startDate->diffInDays($endDate) + 1;

        // Initialize an array of 0's with the length of days in the range
        $dailyRevenue = array_fill(0, $daysInRange, 0);

        // Query to get total revenue based on payment methods
        $revenues = Transaction::whereHas('transactionDeal.transactionHotelDetail')
            ->whereNotNull('transactionNumber')
            ->whereIn('transactionStatusId', [
                TransactionStatus::paid(),
                TransactionStatus::used(),
                TransactionStatus::earn()
            ])
            ->when(!empty($paymentMethods), function ($query) use ($paymentMethods) {
                return $query->whereIn('paymentMethod', $paymentMethods);
            })
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->get();

        // Iterate through each transaction and assign daily revenue
        foreach ($revenues as $transaction) {
            // Get the day index based on the transaction's updated_at date
            $dayIndex = $startDate->diffInDays($transaction->updated_at);

            // Increment the revenue for that specific day
            if ($dayIndex >= 0 && $dayIndex < $daysInRange) {
                $dailyRevenue[$dayIndex] += $transaction->totalPrice;
            }
        }

        // Return the daily revenue array
        return $dailyRevenue;
    }

    public function getTotalBookings($filter, $dateRange)
    {
        [$startDate, $endDate] = $this->getDateRange($filter, $dateRange);

        return Transaction::whereHas('transactionDeal.transactionHotelDetail')
            ->whereIn('transactionStatusId', [
                TransactionStatus::paid(),
                TransactionStatus::used(),
                TransactionStatus::earn()
            ])
            ->when($startDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('updated_at', [$startDate, $endDate]);
            })
            ->count();
    }
    public function getTotalTransactions($filter, $dateRange)
    {
        [$startDate, $endDate] = $this->getDateRange($filter, $dateRange);

        return Transaction::query()
            ->when($startDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('updated_at', [$startDate, $endDate]);
            })
            ->count();
    }
    public function getTotalMasayaPointPurchased($filter, $dateRange)
    {
        [$startDate, $endDate] = $this->getDateRange($filter, $dateRange);

        return DB::table('masayaPointTransactions')
            ->whereNotNull('transactionNo')
            ->whereNotNull('paymentReferenceNo')
            ->when($startDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('updated_at', [$startDate, $endDate]);
            })
            ->sum('masayaPoints');
    }
}
