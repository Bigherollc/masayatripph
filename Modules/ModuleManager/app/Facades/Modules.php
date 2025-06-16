<?php

namespace Modules\ModuleManager\Facades;

use Illuminate\Support\Facades\Facade;
use Modules\ModuleManager\Services\Modules as ModulesService;

class Modules extends Facade
{
    protected static function getFacadeAccessor()
    {
        return ModulesService::class;
    }
}
