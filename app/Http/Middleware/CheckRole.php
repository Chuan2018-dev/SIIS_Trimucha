<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next)
    {
        // Get 'role' value from URL query
        $role = $request->query('role');

        // If role is NOT admin → deny access
        if ($role !== 'admin') {
            return response("ACCESS DENIED: Admins only!", 403);
        }

        // If admin → allow request
        return $next($request);
    }
}
