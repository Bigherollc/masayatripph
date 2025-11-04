<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetGlobalCacheHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Get the response from the application
        $response = $next($request);

        // 2. Apply your custom header logic
        if (!Auth::check() && !$request->is('admin/*') && !$request->is('api/*')) {
            // This is for public pages, for guests.
            // We set the strong Cache-Control and explicitly remove older conflicting headers.
            $response->header('Cache-Control', 'public, max-age=3600, s-maxage=3600');
            $response->header('Pragma', '');      // Clear the older HTTP/1.0 no-cache header
            $response->header('Expires', '');     // Clear the older Expires header
        } else {
            // This is for logged-in users, admin, or api routes.
            // We ensure it is never cached.
            $response->header('Cache-Control', 'no-store, no-cache, must-revalidate');
            // We rely on Laravel's default 'Pragma' and 'Expires' for no-cache scenario
        }

        // 3. Return the modified response
        return $response;
    }
}
