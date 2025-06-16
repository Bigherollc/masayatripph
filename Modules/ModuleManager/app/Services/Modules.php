<?php

namespace Modules\ModuleManager\Services;

use Nwidart\Modules\Facades\Module;

class Modules
{
    public function all()
    {
        $items = [];
        $modules = Module::all();
        $i = 1;

        foreach ($modules as $key => $module) {
            if ($key == 'ModuleManager') continue;

            $items[] = [
                'id' => $i,
                'name' => $key,
                'status' => $module->isEnabled() ? 'Active' : 'Inactive',
            ];

            $i++;
        }

        return $items;
    }
}
