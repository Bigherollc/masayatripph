<?php

namespace Modules\MenuPlus\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Modules\Blog\Models\Post;
use Modules\MenuPlus\Facades\MenuLocations;
use Modules\MenuPlus\Facades\Menus;
use Modules\MenuPlus\Http\Requests\ProcessMenuRequest;
use Modules\MenuPlus\Models\Menu;
use Modules\MenuPlus\Traits\ApiResponse;

//use Modules\Page\Models\Page;

class MenuPlusController extends Controller
{
    use ApiResponse;



    public function index(): View|InertiaResponse
    {
        Inertia::setRootView('MenuPlus::app');


        if (config('menuplus.mode') == 'spa') {

            return inertia('MenuPlus/Index', [
                'menus' => Menus::all(),
                'locations' => MenuLocations::all(),
                'pages' => ['page1','page2'],
                'posts' => ['post1','post2'],
            ]);
        }

        return view('menuplus::index');
    }

    public function menu(Request $request)
    {
        return Menus::get($request->location);
    }

    public function all(): Collection
    {
        return Menus::all();
    }

    public function store(ProcessMenuRequest $request): JsonResponse
    {
        $item = Menus::createMenu($request->validated());

        return $this->success(__('menuplus::common.menu-created'), $item);
    }

    public function update(ProcessMenuRequest $request, Menu $menu): JsonResponse
    {
        $item = Menus::updateMenu($menu, $request->validated());

        return $this->success(__('menuplus::common.menu-updated'), $item);
    }

    public function destroy(Request $request, Menu $menu): JsonResponse
    {
        $deleted = Menus::deleteMenu($menu);

        if ($deleted) {
            return $this->success(__('menuplus::common.menu-destroyed'));
        }

        return $this->failed(__('menuplus::common.menu-destroy-failed'));
    }

    public function sample()
    {
        $menu = Menus::get('main-menu');

        return view('menuplus::sample', compact('menu'));
    }
}
