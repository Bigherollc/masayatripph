<?php

namespace Modules\Membership\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckMembership
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $permission = null)
    {
    	if (!auth()->user()->hasMembershipPermission($permission)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'This action requires membership.'], 403);
            }
            
            return redirect()->route('membership.index')
                ->with('error', 'You need to upgrade your membership to access this feature.');
        }
        return $next($request);
    }
}
