<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Check if the current logged-in user is an admin
        if (session('user_role') === 'admin') {
            return $next($request);
        }

        // If not an admin, redirect them back to dashboard with an error message
        return redirect()->route('admin.dashboard')->with('error', 'You do not have permission to access that page.');
    }
}
