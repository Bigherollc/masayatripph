<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Modules\Dining\Models\Franchise;
use Modules\Dining\Models\Restaurant;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Restaurant::query();
        $restaurants = $query->paginate(10);

        return view('dining::admin.restaurant.demo', [
            'pageType' => 'withHeader',
            'restaurants' => $restaurants
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $franchises = Franchise::get();
        $countries = Country::get();

        return view('dining::admin.restaurant.create.index', [
            'pageType' => 'withHeader',
            'franchises' => $franchises,
            'countries' => $countries
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Restaurant::create($request->all());
        
        return redirect()->route('restaurant.index');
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
        $restaurant = Restaurant::find($id);
        $franchises = Franchise::get();
        $countries = Country::get();

        return view('dining::admin.restaurant.edit.index', [
            'pageType' => 'withHeader',
            'restaurant' => $restaurant,
            'franchises' => $franchises,
            'countries' => $countries
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        Restaurant::find($id)->update($request->all());

        return redirect()->route('restaurant.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Restaurant::destroy($id);

        return redirect()->route('restaurant.index');
    }
}
