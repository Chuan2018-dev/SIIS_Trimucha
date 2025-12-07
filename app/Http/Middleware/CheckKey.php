<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckKey
{
    public function handle(Request $request, Closure $next)
    {
        $key = $request->query('key');

        if ($key !== 'secret123') {
            return response()->json(['message' => 'Unauthorized Access'], 401);
        }

        return $next($request);
    }
}
