<?php

namespace Modules\RestaurantManager\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantManager;
use App\Models\User;
use Illuminate\Http\Request;
use Modules\Dining\Models\Franchise;

class RestaurantManagerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $managers = RestaurantManager::with(['user', 'restaurant.franchise'])->get();

        return view('restaurantmanager::admin.index', [
            'managers' => $managers,
            'pageType' => 'withHeader',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::whereDoesntHave('restaurantManagers')->get();
        $franchises = Franchise::with('restaurants')->get();

        return view('restaurantmanager::admin.create', [
            'users' => $users,
            'franchises' => $franchises,
            'pageType' => 'withHeader',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'restaurant_id' => 'required|exists:restaurant,id',
            'role' => 'required|in:owner,manager,staff',
            'permissions' => 'nullable|json',
        ]);

        // if ($request->is_primary) {
        //     RestaurantManager::where('restaurant_id', $request->restaurant_id)
        //         ->update(['is_primary' => false]);
        // }

        RestaurantManager::create([
            'user_id' => $request->user_id,
            'restaurant_id' => $request->restaurant_id,
            'role' => $request->role,
            'joined_date' => now(),
        ]);

        return redirect()->route('restaurant-manager.index')
            ->with('success', 'Manager assigned successfully');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('restaurantmanager::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RestaurantManager $restaurantManager)
    {
        $users = User::all();
        $franchises = Franchise::with('restaurants')->get();

        return view('restaurantmanager::admin.edit', [
            'restaurantManager' => $restaurantManager,
            'users' => $users,
            'franchises' => $franchises,
            'selectedFranchise' => $restaurantManager->restaurant->franchise_id,
            'pageType' => 'withHeader',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RestaurantManager $restaurantManager)
    {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurant,id',
            'role' => 'required|in:owner,manager,staff',
            'permissions' => 'nullable|json',
        ]);

        $restaurantManager->update($request->all());

        return redirect()->route('restaurant-manager.index')
            ->with('success', 'Manager assigned successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RestaurantManager $restaurantManager)
    {
        $restaurantManager->delete();

        return redirect()->route('restaurant-manager.index')
            ->with('success', 'Manager assigned successfully');
    }
}
