<?php

namespace App\Http\Controllers\RestaurantManager\Auth;

use App\Http\Controllers\Controller;
use App\Models\RestaurantManager;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (auth()->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = auth()->user();
            $manager = RestaurantManager::where('user_id', $user->id)->first();

            if (!$manager) {
                auth()->logout();
                return back()->withErrors(['email' => 'You are not a restaurant manager.']);
            }

            return redirect()->route('restaurant-manager.partner');
        }

        return redirect()->back()->withInput()->with([
            'error' => 'Incorrect password.',
            'pageType' => 'withHeader',
        ]);
    }

    public function loginPage()
    {
        return view('auth.restaurant-manager.login');
    }

}
