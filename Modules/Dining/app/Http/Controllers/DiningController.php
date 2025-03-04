<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Modules\Dining\Models\Restaurant;

class DiningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dining::client.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dining::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        // $restaurant = Restaurant::findOrFail($id);
        // $restaurant->load(['menu.categories', 'schedules', 'country']);

        // $restaurant->menu->transform(function ($menu) {
        //     return [
        //         'id' => $menu->id,
        //         'name' => $menu->name,
        //         'price' => $menu->price,
        //         'image' => $menu->image,
        //         'capacity' => $menu->capacity,
        //         'description' => $menu->description,
        //         'categories' => $menu->categories->pluck('name')->toArray(),
        //     ];
        // });

        // return view('dining::client.restaurant', compact('restaurant'));
    }
    
    /**
     * Show the specified resource.
     */
    public function vouchers()
    {

        return view('dining::client.vouchers');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('dining::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
