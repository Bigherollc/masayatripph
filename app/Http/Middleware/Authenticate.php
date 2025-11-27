<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            // Store the intended URL before redirecting to login
            session()->put('url.intended', $request->url());
            return '/'; // Redirect to homepage where login modal/form is available
        }
        return null;
    }
}
