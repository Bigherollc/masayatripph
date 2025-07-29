<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ThrottleRequests
{
    protected $maxAttempts;
    protected $decayMinutes;

    public function __construct($maxAttempts = 5, $decayMinutes = 1)
    {
        $this->maxAttempts = $maxAttempts;
        $this->decayMinutes = $decayMinutes;
    }

    public static function create($maxAttempts = 1, $decayMinutes = 1)
    {
        return new static($maxAttempts, $decayMinutes);
    }

    public function handle(Request $request, Closure $next)
    {
        $key = $this->resolveRequestSignature($request);

        if ($this->tooManyAttempts($key)) {
            return redirect()->back()->withInput($request->all())->withErrors(['message' => 'Too many requests.']);
        }

        $this->hit($key);

        return $next($request);
    }

    protected function tooManyAttempts($key)
    {
        return Cache::get($key, 0) >= $this->maxAttempts;
    }

    protected function hit($key)
    {
        $current = Cache::increment($key);

        if ($current === 1) {
            Cache::put($key, 1, $this->decayMinutes * 60);
        }
    }

    protected function resolveRequestSignature(Request $request)
    {
        return sprintf('%s|%s', $request->ip(), $request->path());
    }
}