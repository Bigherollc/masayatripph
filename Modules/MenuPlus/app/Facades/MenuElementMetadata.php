<?php

namespace Modules\MenuPlus\Facades;

use Illuminate\Support\Facades\Facade;
use Modules\MenuPlus\Services\MenuElementMetadata as MenuElementMetadataService;

class MenuElementMetadata extends Facade
{
    protected static function getFacadeAccessor()
    {
        return MenuElementMetadataService::class;
    }
}
