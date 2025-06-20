<?php

namespace Modules\MenuPlus\Facades;

use Illuminate\Support\Facades\Facade;
use Modules\MenuPlus\Services\MenuLocations as MenuLocationsService;

class MenuLocations extends Facade
{
    protected static function getFacadeAccessor()
    {
        return MenuLocationsService::class;
    }
}
