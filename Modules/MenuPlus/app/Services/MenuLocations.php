<?php

namespace Modules\MenuPlus\Services;

use Modules\MenuPlus\Facades\Menus;
use Modules\MenuPlus\Models\MenuLocation;

class MenuLocations
{
    public function all()
    {
        return MenuLocation::with('menu')->get();

        $items = MenuLocation::all();
        $items->load('menu');

        return $items;
    }

    public function createMenuLocation($payload): MenuLocation
    {
        return MenuLocation::create($payload);
    }

    public function updateMenuLocation($item, $payload): MenuLocation
    {
        $item->fill($payload);
        $item->update();

        return $item->refresh();
    }

    public function deleteMenuLocation($item): int
    {
        return $item->delete();
    }

    public function updateActiveMenus($payload)
    {
        Menus::deactivateMenus();

        foreach ($payload['items'] as $item) {
            $location = MenuLocation::find($item['id']);
            $location->menu_id = dereference($item)->menu ?? null;
            $location->update();
            $location->menu()->update([ 'active' => true ]);
        }
    }
}
