<?php

namespace Modules\MenuPlus\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\MenuPlus\Facades\MenuLocations;
use Modules\MenuPlus\Http\Requests\ProcessActiveMenusRequest;
use Modules\MenuPlus\Http\Requests\ProcessMenuLocationRequest;
use Modules\MenuPlus\Models\MenuLocation;
use Modules\MenuPlus\Traits\ApiResponse;

class MenuLocationController extends Controller
{
    use ApiResponse;

    public function all(): Collection
    {
        return MenuLocations::all();
    }

    public function store(ProcessMenuLocationRequest $request): JsonResponse
    {
        $item = MenuLocations::createMenuLocation($request->validated());

        return $this->success(__('menuplus::common.location-created'), $item);
    }

    public function update(ProcessMenuLocationRequest $request, MenuLocation $location): JsonResponse
    {
        $item = MenuLocations::updateMenuLocation($location, $request->validated());

        return $this->success(__('menuplus::common.location-updated'), $item);
    }

    public function destroy(MenuLocation $location): JsonResponse
    {
        $deleted = MenuLocations::deleteMenuLocation($location);

        if ($deleted) {
            return $this->success(__('menuplus::common.location-destroyed'));
        }

        return $this->failed(__('role::common.location-destroy-failed'));
    }

    public function updateActiveMenus(ProcessActiveMenusRequest $request)
    {
        MenuLocations::updateActiveMenus($request->validated());

        return $this->success(__('menuplus::common.active-menus-updated'));
    }
}
