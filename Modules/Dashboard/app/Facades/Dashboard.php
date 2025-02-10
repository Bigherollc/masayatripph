<?php

namespace Modules\Dashboard\Facades;

use Illuminate\Support\Facades\Facade;
use Modules\Dashboard\Services\DashboardService;

///**
//* @method static getTotalRevenue(array $filter,$date_range)
//* @method static getTotalBookings(array $filter,$date_range)
//* @method static getTotalTransactions(array $filter,$date_range)
//* @method static getTotalMasayaPointPurchased(array $filter,$date_range)
//* @method static getDailyRevenue(array $filter,$date_range,$paymentMethods)
// */
class Dashboard extends Facade
{
    protected static function getFacadeAccessor()
    {
        return DashboardService::class;
    }
}
