<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomerMidleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && in_array(Auth::user()->userTypeId,[3,15])) {
            return $next($request);
        }

        // Store the full URL including query parameters
        $fullUrl = $request->fullUrl();
        \Log::info('CustomerMidleware storing URL: ' . $fullUrl);
        session()->put('url.intended', $fullUrl);
        
        return redirect('/');
    }
}
