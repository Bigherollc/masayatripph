<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Modules\Dining\Models\Restaurant;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Stmt\If_;

class DiningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dining::index');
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
     *  Show the list of resources.
     */
    public function get(Request $request)
    {
        $query = Restaurant::query()
            ->with(['menu.categories', 'schedules', 'country'])
            ->where('is_active', 1);

        // Filter by available times (Target Date)
        // if ($request->has('selectedDates')) {
        //     $selectedDates = $request->input('selectedDates');

        //     $query->whereHas('schedule', function ($q) use ($selectedDates) {
        //         foreach ($selectedDates as $date) {
        //             $q->orWhereJsonContains('days', $date);
        //         }
        //     });
        // }

        // Filter by cuisine type
        // if ($request->has('selectedCuisines')) {
        //     $selectedCuisines = $request->input('selectedCuisines');

        //     $query->where(function ($q) use ($selectedCuisines) {
        //         foreach ($selectedCuisines as $cuisine) {
        //             $q->orWhereJsonContains('cuisine', $cuisine);
        //         }
        //     });
        // }

        // Filter by city
        if ($request->filled('selectedCity')) {
            $query->whereRaw('LOWER(city) = ?', [strtolower($request->input('selectedCity'))]);
        }

        // Filter by restaurant name
        if ($request->filled('selectedRestaurant')) {
            $query->where('name', 'LIKE', '%' . $request->input('selectedRestaurant') . '%');
        }

        // Execute query and return results
        $restaurants = $query->get();

        return response()->json($restaurants);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        $restaurant->load(['menu.categories', 'schedules', 'country']);

        $restaurant->menu->transform(function ($menu) {
            return [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'image' => $menu->image,
                'capacity' => $menu->capacity,
                'description' => $menu->description,
                'categories' => $menu->categories->pluck('name')->toArray(),
            ];
        });

        return view('dining::restaurant', compact('restaurant'));
    }
    
    /**
     * Show the specified resource.
     */
    public function reservation($id)
    {

        return view('dining::reservation');
    }

    /**
     * Show the specified resource.
     */
    public function partner()
    {
        $user = Auth::user();

        if (!empty($user)) {
            if (!$user->isDiningAdmin()) abort(403);

            $restaurant = $user->diningDetails()->restaurant;
            
            $data = [
                'id' => $user->id,
                'name' => $user->firstName . ' ' . $user->lastName,
                'designation' => $user->diningDetails()->designation,
                'restaurant' => $restaurant,
            ];

            return view('dining::partner', compact('data'));
        }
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
