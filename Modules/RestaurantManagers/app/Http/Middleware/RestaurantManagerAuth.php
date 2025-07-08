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

        $manager = Auth::guard('partner')->user();

        // Check if manager has Restaurant Manager system role
        if (!$manager->hasRole('Restaurant Manager')) {
            Auth::guard('partner')->logout();
            return redirect()->route('partner.loginForm')->with('error', 'Access denied. You are not registered as a restaurant manager.');
        }

        // Check if manager has valid role and is active
        if (!$manager->is_active || !in_array($manager->role, ['owner', 'manager', 'staff'])) {
            Auth::guard('partner')->logout();
            return redirect()->route('partner.loginForm')->with('error', 'Access denied. Your account is inactive or has an invalid role.');
        }

        return $next($request);
    }
}
