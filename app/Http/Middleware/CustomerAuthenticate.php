<?php

namespace App\Http\Middleware;

class CustomerAuthenticate
{
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('home', ['hotel' => $request->hotel]);
        }
        
    }
}
