<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestaurantManagerGuest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated with partner guard
        if (auth()->guard('partner')->check()) {
            $user = auth()->guard('partner')->user();
            
            // If the user is a restaurant manager, redirect to dashboard
            if ($user->hasRole('Restaurant Manager')) {
                return redirect()->route('partner.dashboard');
            }
        }
        
        return $next($request);
    }
}