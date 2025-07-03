<?php

namespace Modules\RestaurantManagers\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Modules\RestaurantManagers\Models\RestaurantManager;
use App\Models\User;
use App\Models\DiningUser;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Dining\Models\Franchise;

class UserRestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Redirect to restaurant managers index since that shows all user-restaurant assignments
        return redirect()->route('admin.restaurant-managers.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::whereDoesntHave('restaurantManagers')->get();
        $franchises = Franchise::with('restaurants')->get();

        return view('restaurantmanagers::admin.create', [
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
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'restaurant_id' => 'required|exists:restaurant,id',
            'role' => 'required|in:owner,manager,staff',
        ]);

        $user = User::create([
            'firstName' => $request->firstName,
            'lastName' => $request->lastName,
            'email' => $request->email,
            'userTypeId' => 3,
            'password' => Hash::make($request->password),
        ]);

        // Assign the Restaurant Manager role to the user
        $user->assignRole('Restaurant Manager');

        $manager = RestaurantManager::create([
            'user_id' => $user->id,
            'restaurant_id' => $request->restaurant_id,
            'role' => $request->role,
            'joined_date' => now(),
            'is_primary' => $request->role === 'owner',
            'is_active' => true,
        ]);

        // Create the dining user entry (same as registration)
        DiningUser::create([
            'userId' => $user->id,
            'restaurantId' => $request->restaurant_id,
            'designation' => ucfirst($request->role),
        ]);

        return redirect()->route('admin.restaurant-managers.index')
            ->with('success', 'Restaurant manager created and assigned successfully.');
    }
}
