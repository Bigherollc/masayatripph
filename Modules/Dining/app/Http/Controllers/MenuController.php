<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Dining\Models\Menu;
use Modules\Dining\Models\Franchise;
use Modules\Dining\Models\Restaurant;
use Modules\Dining\Models\CategoryFood;
use Modules\Dining\Models\MenuCategoryFood;
use Modules\Preference\Models\Currency;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Menu::query();
        $menus = $query->paginate(10);

        return view('dining::admin.menu.index', [
            'pageType' => 'withHeader',
            'menus' => $menus
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $franchises = Franchise::get();
        $restaurants = Restaurant::get();
        $categories = CategoryFood::get();
        $currencies = Currency::get();

        return view('dining::admin.menu.create', [
            'pageType' => 'withHeader',
            'franchises' => $franchises,
            'restaurants' => $restaurants,
            'categories' => $categories,
            'currencies' => $currencies
        ]);
    }

    /**
     * Store a newly created resource in storage-setting.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        $data['created_by'] = Auth::user()->id;
        $categoryId = intval($data['category_food_id']);

        $menu = Menu::create($data);

        if (!empty($categoryId)) {
            $menuCategoryFoodData = [
                'menu_id' => $menu->id,
                'category_food_id' => $categoryId
            ];

           $menuCategoryFood = MenuCategoryFood::create($menuCategoryFoodData);
           $menu->menu_category_food_id = $menuCategoryFood->id;
           $menu->save();
        }

        return redirect()->route('menu.index');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('dining::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $menu = Menu::find($id);
        $franchises = Franchise::get();
        $restaurants = Restaurant::get();
        $categories = CategoryFood::get();
        $currencies = Currency::get();

        return view('dining::admin.menu.edit', [
            'pageType'      => 'withHeader',
            'menu'          => $menu,
            'franchises'    => $franchises,
            'restaurants'   => $restaurants,
            'categories'    => $categories,
            'currencies'    => $currencies
        ]);
    }

    /**
     * Update the specified resource in storage-setting.
     */
    public function update(Request $request, $id)
    {
        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        $categoryId = intval($data['category_food_id']);

        $menu = Menu::findOrFail($id);

        if (!empty($categoryId) && $categoryId != $menu->menuCategoryFood->category_food_id) {
            \Log::debug('Category ID: ' . $categoryId);
           $menuCategoryFood = MenuCategoryFood::findOrFail($menu->menu_category_food_id);
           $menuCategoryFood->category_food_id = $categoryId;
           $menuCategoryFood->save();
        }

        $menu->update($data);

        return redirect()->route('menu.index');
    }

    /**
     * Remove the specified resource from storage-setting.
     */
    public function destroy($id)
    {
        Menu::destroy($id);

        return redirect()->route('menu.index');
    }
}
