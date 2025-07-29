<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;

class CustomerAuthenticate
{
    protected function redirectTo(Request $request)
    {
        if (! $request->expectsJson()) {
            // Store the intended URL before redirecting
            $fullUrl = $request->fullUrl();
            session()->put('url.intended', $fullUrl);
            
            return route('home', ['hotel' => $request->hotel]);
        }
        
    }
}
