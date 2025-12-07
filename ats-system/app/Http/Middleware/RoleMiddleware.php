<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('login'); // not logged in
        }

        // check if user has the required role
        if (!Auth::user()->roles()->where('name', $role)->exists()) {
            abort(403, 'Unauthorized action.'); // Forbidden
        }

        return $next($request);
    }
}
