<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\RestaurantManager;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\Dining\Models\Franchise;
use Modules\Dining\Models\Restaurant;

class RestaurantManagerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $managers = RestaurantManager::with(['user', 'restaurant.franchise'])->get();

        return view('admin::restaurant-manager.index', [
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

        return view('admin::restaurant-manager.create', [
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
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RestaurantManager $restaurantManager)
    {
        $users = User::all();
        $franchises = Franchise::with('restaurants')->get();
        return view('admin::restaurant-manager.edit', [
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

    public function getRestaurant(Request $request, int $franchiseId)
    {
        $perPage = $request->input('per_page', 10);
        $query = Restaurant::where('franchise_id', $franchiseId);

        if ($search = $request->input('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $restaurants = $query->paginate($perPage);

        return response()->json([
            'results' => $restaurants->items(),
            'pagination' => ['more' => $restaurants->hasMorePages()]
        ]);
    }

    public function getRestaurantSearch(Request $request)
    {
        $franchiseId = $request->input('franchise_id');
        $perPage = 10;
        $page = $request->input('page', 1);
        $search = $request->input('q');

        $query = Restaurant::where('franchise_id', $franchiseId);
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $restaurants = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'results' => $restaurants->map(function ($restaurant) {
                return [
                    'id' => $restaurant->id,
                    'text' => $restaurant->name
                ];
            }),
            'pagination' => [
                'more' => $restaurants->hasMorePages()
            ],
        ]);
    }
}
