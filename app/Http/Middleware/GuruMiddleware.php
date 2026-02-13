<?php
// app/Http/Middleware/GuruMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class GuruMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role !== 'guru') {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}