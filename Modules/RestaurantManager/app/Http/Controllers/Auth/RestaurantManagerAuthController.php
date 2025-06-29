<?php

namespace Modules\RestaurantManager\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\RestaurantManager;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Dining\Models\Restaurant;

class RestaurantManagerAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('restaurantmanager::auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            if ($user->restaurantManager) {
                return redirect()->route('restaurant-manager.dashboard');
            }

            Auth::logout();
            return back()->withErrors([
                'email' => 'You are not registered as a restaurant manager.',
            ]);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('restaurant-manager.login');
    }

    public function showRegistrationForm()
    {
        $restaurants = Restaurant::all();
        return view('restaurantmanager::auth.register', compact('restaurants'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'restaurant_id' => 'required|exists:restaurants,id',
            'role' => 'required|in:owner,manager,staff',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $manager = RestaurantManager::create([
            'user_id' => $user->id,
            'restaurant_id' => $request->restaurant_id,
            'role' => $request->role,
            'joined_date' => now(),
            'is_primary' => $request->role === 'owner',
        ]);

        Auth::login($user);

        return redirect()->route('restaurant-manager.dashboard');
    }

    public function dashboard()
    {
        $manager = auth()->user()->restaurantManager;
        return view('restaurantmanager::dashboard', [
            'manager' => $manager,
            'pageType' => 'withHeader',
        ]);
    }
}
