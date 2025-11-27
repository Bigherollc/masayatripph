<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimezoneHelper
{
    /**
     * Get user's timezone from various sources
     * 
     * @param Request|null $request
     * @return string
     */
    public static function getUserTimezone($request = null)
    {
        // Try to get timezone from request header (sent by frontend)
        if ($request && $request->header('X-Timezone')) {
            return $request->header('X-Timezone');
        }
        
        // Try to get timezone from request parameter
        if ($request && $request->input('timezone')) {
            return $request->input('timezone');
        }
        
        // Try to get timezone from session
        if (session()->has('user_timezone')) {
            return session('user_timezone');
        }
        
        // Try to get timezone from authenticated user if available
        if (Auth::check() && Auth::user()->timezone) {
            return Auth::user()->timezone;
        }
        
        // Default fallback - you can make this configurable
        return config('app.default_user_timezone', 'Asia/Manila');
    }
    
    /**
     * Get user's timezone with fallback to specific timezone
     * 
     * @param Request|null $request
     * @param string $fallback
     * @return string
     */
    public static function getUserTimezoneWithFallback($request = null, $fallback = 'Asia/Manila')
    {
        $timezone = self::getUserTimezone($request);
        
        // If we got the default and a custom fallback is provided, use the custom fallback
        if ($timezone === config('app.default_user_timezone', 'Asia/Manila') && $fallback !== 'Asia/Manila') {
            return $fallback;
        }
        
        return $timezone;
    }
}
