<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerAuthenticate
{
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('home', ['hotel' => $request->hotel]);
        }
    }
}
