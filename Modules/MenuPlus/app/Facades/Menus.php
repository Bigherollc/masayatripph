<?php

namespace Modules\MenuPlus\Facades;

use Illuminate\Support\Facades\Facade;
use Modules\MenuPlus\Services\Menus as MenusService;

class Menus extends Facade
{
    protected static function getFacadeAccessor()
    {
        return MenusService::class;
    }
}
