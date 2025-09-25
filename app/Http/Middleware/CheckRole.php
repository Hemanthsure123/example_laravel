<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (Auth::user()->role !== $role) {
            return redirect('/dashboard')->with('error', 'Access denied');
        }
        return $next($request);
    }
}