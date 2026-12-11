<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\AdminSecurityLog;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AdminTwoFactorSettingController extends Controller
{
    public function index()
    {
        $twoFactor = SiteSetting::getAdminTwoFactorState();
        $logsTableReady = Schema::hasTable('admin_security_logs');
        $recentLogs = collect();
        $logStats = [
            'total' => 0,
            'success' => 0,
            'failed' => 0,
        ];

        if ($logsTableReady) {
            $recentLogs = AdminSecurityLog::with('user:id,name,email')
                ->orderByDesc('id')
                ->limit(10)
                ->get();

            $logStats = [
                'total' => AdminSecurityLog::count(),
                'success' => AdminSecurityLog::where('event_type', 'login_success')->count(),
                'failed' => AdminSecurityLog::whereIn('event_type', [
                    'login_failed',
                    'rate_limited',
                    'ip_blocked',
                    'two_factor_failed',
                    'two_factor_locked',
                ])->count(),
            ];
        }

        return view('back.admin.setting.two_factor', compact('twoFactor', 'logsTableReady', 'recentLogs', 'logStats'));
    }

    public function securityLogs(Request $request)
    {
        $logsTableReady = Schema::hasTable('admin_security_logs');
        $filter = trim((string) $request->query('filter', 'all'));
        $search = trim((string) $request->query('search', ''));

        $logs = collect();
        $stats = [
            'total' => 0,
            'successCount' => 0,
            'failedCount' => 0,
            'alertsSentCount' => 0,
        ];

        if ($logsTableReady) {
            $stats = [
                'total' => AdminSecurityLog::count(),
                'successCount' => AdminSecurityLog::where('event_type', 'login_success')->count(),
                'failedCount' => AdminSecurityLog::whereIn('event_type', [
                    'login_failed',
                    'rate_limited',
                    'ip_blocked',
                    'two_factor_failed',
                    'two_factor_locked',
                ])->count(),
                'alertsSentCount' => AdminSecurityLog::where('alert_sent', true)->count(),
            ];

            $query = AdminSecurityLog::with('user:id,name,email')->orderByDesc('id');

            if ($filter === 'login_success') {
                $query->where('event_type', 'login_success');
            } elseif ($filter === 'login_failed') {
                $query->whereIn('event_type', ['login_failed', 'ip_blocked']);
            } elseif ($filter === 'rate_limited') {
                $query->where('event_type', 'rate_limited');
            } elseif ($filter === 'two_factor') {
                $query->whereIn('event_type', ['two_factor_failed', 'two_factor_locked', 'two_factor_toggled']);
            }

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('email_input', 'like', '%' . $search . '%')
                      ->orWhere('ip_address', 'like', '%' . $search . '%');
                });
            }

            $logs = $query->paginate(25)->withQueryString();
        }

        return view('back.admin.setting.security_logs', compact('logs', 'stats', 'filter', 'search', 'logsTableReady'));
    }

    public function toggle(Request $request)
    {
        if (!Schema::hasColumn('site_settings', 'admin_2fa_enabled')) {
            return redirect()->back()->with([
                'message' => 'Admin 2FA database columns are missing. Please run database migrations first.',
                'alert-type' => 'error',
            ]);
        }

        $action = $request->input('action');
        $enable = $action === 'enable'
            ? true
            : ($action === 'disable' ? false : !SiteSetting::isAdminTwoFactorEnabled());

        $user = Auth::user();
        $updatedBy = $user ? ($user->name . ' (' . $user->email . ')') : 'Developer';

        $setting = SiteSetting::firstOrNew(['id' => 1]);
        $setting->admin_2fa_enabled = $enable;
        $setting->admin_2fa_updated_by = $updatedBy;
        $setting->admin_2fa_updated_at = now();
        $setting->save();

        Cache::forget('site_setting_1');

        // Keep the current developer session verified so enabling 2FA does not interrupt them mid-session.
        $request->session()->put('admin_2fa_verified', true);

        Log::info('Admin 2FA setting updated', [
            'enabled' => $enable,
            'updated_by_id' => $user?->id,
            'updated_by' => $updatedBy,
            'ip' => $request->ip(),
        ]);

        AdminSecurityLog::record([
            'user_id' => $user?->id,
            'email_input' => $user?->email,
            'event_type' => 'two_factor_toggled',
            'status' => 'info',
            'reason' => $enable ? '2fa_enabled' : '2fa_disabled',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'alert_sent' => false,
        ]);

        return redirect()->route('admin.security.2fa.index')->with([
            'message' => $enable
                ? 'Admin Two-Factor Authentication (2FA) has been enabled.'
                : 'Admin Two-Factor Authentication (2FA) has been disabled. Admin sign-in alerts remain active.',
            'alert-type' => $enable ? 'success' : 'warning',
        ]);
    }
}
