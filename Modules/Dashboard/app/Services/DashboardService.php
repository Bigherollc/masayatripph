<?php

namespace Modules\Dashboard\Services;

use App\Models\Transaction;
use App\Models\TransactionStatus;
use Carbon\Carbon;

class DashboardService
{
    public function getDateRange($filter, $dateRange)
    {
        $startDate = null;
        $endDate = Carbon::now();

        if ($filter == 'custom' && is_array($dateRange)) {
            [$start, $end] =  $dateRange;
            $startDate = Carbon::parse($start)->startOfDay();
            $endDate = $end ? Carbon::parse($end)->endOfDay() : now()->endOfDay();
        } else {
            $dateRange = null;
            switch ($filter) {
                case 'daily':
                    $startDate = Carbon::now()->startOfDay();
                    $endDate = $endDate->endOfDay();
                    break;
                case 'weekly':
                    $startDate = Carbon::now()->startOfWeek();
                    $endDate = $endDate->endOfWeek();
                    break;
                case 'monthly':
                    $startDate = Carbon::now()->startOfMonth();
                    $endDate = $endDate->endOfMonth();
                    break;
                case 'yearly':
                    $startDate = Carbon::now()->startOfYear();
                    $endDate = $endDate->endOfYear();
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

    public function getTotalRevenue($filter, $dateRange, $type = 'hotel')
    {
        [$startDate, $endDate] = $this->getDateRange($filter, $dateRange);

        $relation = match ($type) {
            'hotel' => 'transactionDeal.transactionHotelDetail',
            'dining' => 'transactionDeal.transactionDiningDetail',
            default => 'transactionDeal.transactionTravelPackageDetail',
        };

        return Transaction::whereHas($relation)
            ->whereNotNull('transactionNumber')
            ->whereIn('transactionStatusId', [
                TransactionStatus::paid(),
                TransactionStatus::used(),
                TransactionStatus::earn()
            ])
            // ->whereNotIn('paymentMethod', ['Epic Points', 'Masaya Points'])
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('updated_at', [$startDate, $endDate]);
            })->sum('amountPaid') ?? 0;
    }

    public function getDailyRevenue($dateRange = 'this_month', $paymentMethods = [], $type = 'hotel')
    {
        if ($dateRange === 'last_month') {
            $startDate = Carbon::now()->subMonthNoOverflow()->startOfMonth();
            $endDate = Carbon::now()->subMonthNoOverflow()->endOfMonth();
        } elseif ($dateRange === 'this_month') {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
        } else {
            [$startDate, $endDate] = explode(' - ', $dateRange);
            $startDate = Carbon::createFromFormat('m/d/Y', trim($startDate));
            $endDate = Carbon::createFromFormat('m/d/Y', trim($endDate));
        }

        $daysInRange = $startDate->diffInDays($endDate) + 1;
        $dailyRevenue = array_fill(0, $daysInRange, 0);

        $relation = match ($type) {
            'hotel' => 'transactionDeal.transactionHotelDetail',
            'dining' => 'transactionDeal.transactionDiningDetail',
            default => 'transactionDeal.transactionTravelPackageDetail',
        };

        $revenues = Transaction::whereHas($relation)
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

        foreach ($revenues as $transaction) {
            $dayIndex = $startDate->diffInDays(Carbon::parse($transaction->updated_at));
            if ($dayIndex >= 0 && $dayIndex < $daysInRange) {
                $dailyRevenue[$dayIndex] += $transaction->amountPaid;
            }
        }

        return $dailyRevenue;
    }

    public function getTotalBookings($filter, $dateRange, $type = 'hotel')
    {
        [$startDate, $endDate] = $this->getDateRange($filter, $dateRange);

        $relation = match ($type) {
            'hotel' => 'transactionDeal.transactionHotelDetail',
            'dining' => 'transactionDeal.transactionDiningDetail',
            default => 'transactionDeal.transactionTravelPackageDetail',
        };

        return Transaction::whereHas($relation)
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

    public function getTotalTransactions($filter, $dateRange, $type = 'hotel')
    {
        [$startDate, $endDate] = $this->getDateRange($filter, $dateRange);

        $relation = match ($type) {
            'hotel' => 'transactionDeal.transactionHotelDetail',
            'dining' => 'transactionDeal.transactionDiningDetail'
        };

        return Transaction::whereHas($relation)
            ->when($startDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('updated_at', [$startDate, $endDate]);
            })
            ->count();
    }

    public function getTotalMasayaPointPurchased($filter, $dateRange, $type = 'hotel')
    {
        [$startDate, $endDate] = $this->getDateRange($filter, $dateRange);

        $relation = match ($type) {
            'hotel' => 'transactionDeal.transactionHotelDetail',
            'dining' => 'transactionDeal.transactionDiningDetail',
            default => 'transactionDeal.transactionTravelPackageDetail',
        };

        return Transaction::whereHas($relation)
            ->whereNotNull('transactionNumber')
            ->whereIn('transactionStatusId', [
                TransactionStatus::paid(),
                TransactionStatus::used(),
                TransactionStatus::earn()
            ])
            ->where('paymentMethod', '=', 'Masaya Points')
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('updated_at', [$startDate, $endDate]);
            })
            ->sum('amountPaid') ?? 0;
    }
}
