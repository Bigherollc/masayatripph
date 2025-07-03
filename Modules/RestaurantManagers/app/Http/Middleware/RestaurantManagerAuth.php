<?php

namespace Modules\RestaurantManagers\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RestaurantManagerAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::guard('partner')->check()) {
            return redirect()->route('partner.loginForm')->with('error', 'Please login as a restaurant manager.');
        }

        $user = Auth::guard('partner')->user();

        // Check if user has Restaurant Manager system role
        if (!$user->hasRole('Restaurant Manager')) {
            Auth::guard('partner')->logout();
            return redirect()->route('partner.loginForm')->with('error', 'Access denied. You are not registered as a restaurant manager.');
        }

        // Check if user has a restaurant manager record with valid role
        $restaurantManager = $user->restaurantManagers()->active()->first();
        
        if ($restaurantManager && !in_array($restaurantManager->role, ['owner', 'manager', 'staff'])) {
            Auth::guard('partner')->logout();
            return redirect()->route('partner.loginForm')->with('error', 'Access denied. Invalid restaurant manager role.');
        }

        // Allow access if user has system role (even if no restaurant manager record exists yet)
        return $next($request);
    }
}
