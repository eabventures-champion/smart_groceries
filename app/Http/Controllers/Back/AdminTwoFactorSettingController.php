<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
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
        return view('back.admin.setting.two_factor', compact('twoFactor'));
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

        return redirect()->route('admin.security.2fa.index')->with([
            'message' => $enable
                ? 'Admin Two-Factor Authentication (2FA) has been enabled.'
                : 'Admin Two-Factor Authentication (2FA) has been disabled. Admin sign-in alerts remain active.',
            'alert-type' => $enable ? 'success' : 'warning',
        ]);
    }
}
