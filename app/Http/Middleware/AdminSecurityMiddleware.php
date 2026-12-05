<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminSecurityMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Optional IP Allowlist (comma-separated in .env: ADMIN_ALLOWED_IPS=127.0.0.1,::1,...)
        $allowedIpsRaw = trim((string) env('ADMIN_ALLOWED_IPS', ''));
        if ($allowedIpsRaw !== '') {
            $allowedIps = array_filter(array_map('trim', explode(',', $allowedIpsRaw)));
            if (!empty($allowedIps) && !in_array($request->ip(), $allowedIps, true)) {
                Log::warning('Admin access blocked by IP allowlist', [
                    'ip' => $request->ip(),
                    'url' => $request->fullUrl(),
                    'user_id' => Auth::id(),
                ]);
                abort(403, 'Access denied from this IP address.');
            }
        }

        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $user = Auth::user();

        // 2. Enforce strict admin role and active status
        if ($user->role !== 'admin' || $user->status !== 'active') {
            Log::warning('Unauthorized admin panel access attempt', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);

            if ($user->role === 'admin' && $user->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('admin.login')->with('error', 'Your admin account is not active.');
            }

            abort(403, 'Unauthorized access.');
        }

        // 3. Enforce Admin 2FA verification (enabled by default; toggle via ADMIN_2FA_ENABLED)
        $require2fa = filter_var(env('ADMIN_2FA_ENABLED', true), FILTER_VALIDATE_BOOLEAN);
        if ($require2fa && !$request->session()->get('admin_2fa_verified', false)) {
            return redirect()->route('admin.2fa.show');
        }

        // 4. Enforce Idle Session Timeout (default 30 minutes via ADMIN_IDLE_TIMEOUT)
        $timeoutMinutes = max(5, (int) env('ADMIN_IDLE_TIMEOUT', 30));
        $lastActivity = (int) $request->session()->get('admin_last_activity', 0);

        if ($lastActivity > 0 && (time() - $lastActivity) > ($timeoutMinutes * 60)) {
            Log::info('Admin session expired due to inactivity', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
            ]);

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->with('error', 'Your admin session expired due to inactivity. Please sign in again.');
        }

        $request->session()->put('admin_last_activity', time());

        return $next($request);
    }
}
