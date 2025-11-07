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
        $response = $next($request);

        if (!Auth::check() && !$request->is('admin/*') && !$request->is('api/*')) {
            $response->header('Cache-Control', 'public, max-age=3600, s-maxage=3600');
            $response->header('Pragma', '');
            $response->header('Expires', '');
        } else {
            $response->header('Cache-Control', 'no-store, no-cache, must-revalidate');
        }
        return $response;
    }
}
