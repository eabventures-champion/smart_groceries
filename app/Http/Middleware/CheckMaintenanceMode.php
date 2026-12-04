<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckMaintenanceMode
{
    public static function statePath(): string
    {
        return storage_path('framework/app_maintenance.json');
    }

    public static function getState(): array
    {
        $path = self::statePath();
        $defaults = [
            'enabled' => false,
            'title' => "We'll Be Right Back!",
            'message' => 'Smart Groceries is currently undergoing scheduled maintenance to improve your experience. Please check back shortly.',
            'retry_after' => null,
            'allow_admins' => true,
            'enabled_by' => null,
            'enabled_at' => null,
        ];

        if (!is_file($path)) {
            return $defaults;
        }

        $decoded = json_decode((string) @file_get_contents($path), true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        return array_merge($defaults, $decoded);
    }

    public static function isEnabled(): bool
    {
        $path = self::statePath();
        if (!is_file($path)) {
            return false;
        }

        $state = self::getState();
        return !empty($state['enabled']);
    }

    public function handle(Request $request, Closure $next)
    {
        if (!self::isEnabled()) {
            return $next($request);
        }

        // Always allow admin panel, admin login, auth login/logout so developers are never locked out.
        if (
            $request->is('admin') ||
            $request->is('admin/*') ||
            $request->is('login') ||
            $request->is('logout')
        ) {
            return $next($request);
        }

        $state = self::getState();

        // Optionally allow logged-in admins to preview the storefront while in maintenance mode.
        if (!empty($state['allow_admins']) && Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => $state['message'],
                'maintenance' => true,
                'retry_after' => $state['retry_after'],
            ], 503)->header('Retry-After', '300');
        }

        return response()
            ->view('errors.maintenance', ['maintenance' => $state], 503)
            ->header('Retry-After', '300');
    }
}
