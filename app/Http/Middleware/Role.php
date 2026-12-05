<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use App\Models\User;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (Auth::check()) {
            $expireTime = Carbon::now()->addSeconds(30);
            Cache::put('user-is-online' . Auth::user()->id, true, $expireTime);
            User::where('id', Auth::user()->id)->update(['last_seen' => Carbon::now()]);

            // Eject inactive, suspended, or disabled users mid-session
            if (Auth::user()->status !== 'active') {
                $accountStatus = Auth::user()->status;

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if (in_array($accountStatus, ['suspended', 'disabled'], true)) {
                    return redirect()->route('login')->with('account_status', $accountStatus);
                }

                return redirect()->route('login')->with('error', 'Your account is not active.');
            }
         }

        if($request->user()->role !== $role){
            if ($role === 'admin') {
                \Illuminate\Support\Facades\Log::warning('Non-admin attempted to access admin route', [
                    'user_id' => $request->user()->id,
                    'role' => $request->user()->role,
                    'ip' => $request->ip(),
                    'url' => $request->fullUrl(),
                ]);
            }

            $redirectTo = match($request->user()->role) {
                'admin' => 'admin/dashboard',
                'expert' => 'expert/dashboard',
                'vendor' => 'vendor/dashboard',
                default => 'dashboard',
            };
            return redirect($redirectTo);
        }
        
        return $next($request);
    }
}
