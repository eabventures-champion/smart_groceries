<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureDeveloperRole
{
    /**
     * Restrict access to admin users holding the Developer role (or maintenance.manage permission).
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user || !$user->isDeveloper()) {
            abort(403, 'Access denied. Only admins with the Developer role can manage developer settings.');
        }

        return $next($request);
    }
}
