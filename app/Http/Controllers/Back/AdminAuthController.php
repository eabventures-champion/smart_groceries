<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\AdminSecurityLog;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AdminAuthController extends Controller
{
    protected function checkIpAllowlist(Request $request): void
    {
        $allowedIpsRaw = trim((string) env('ADMIN_ALLOWED_IPS', ''));
        if ($allowedIpsRaw !== '') {
            $allowedIps = array_filter(array_map('trim', explode(',', $allowedIpsRaw)));
            if (!empty($allowedIps) && !in_array($request->ip(), $allowedIps, true)) {
                Log::warning('Admin login page blocked by IP allowlist', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                AdminSecurityLog::record([
                    'user_id' => null,
                    'email_input' => null,
                    'event_type' => 'ip_blocked',
                    'status' => 'failed',
                    'reason' => 'ip_allowlist_blocked',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'alert_sent' => false,
                ]);

                abort(403, 'Access denied from this IP address.');
            }
        }
    }

    public function showLogin(Request $request)
    {
        $this->checkIpAllowlist($request);
        return view('back.admin.login');
    }

    public function authenticate(Request $request)
    {
        $this->checkIpAllowlist($request);

        $request->validate([
            'email' => ['required', 'string', 'max:190'],
            'password' => ['required', 'string', 'max:190'],
        ]);

        $loginInput = trim((string) $request->input('email'));
        $accountKey = 'admin_login:' . Str::lower($loginInput) . '|' . $request->ip();
        $ipKey = 'admin_login_ip:' . $request->ip();

        if (RateLimiter::tooManyAttempts($accountKey, 5) || RateLimiter::tooManyAttempts($ipKey, 10)) {
            $seconds = max(RateLimiter::availableIn($accountKey), RateLimiter::availableIn($ipKey));
            Log::warning('Admin login rate limit exceeded', [
                'input' => $loginInput,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $targetUser = User::where('email', $loginInput)->orWhere('username', $loginInput)->first();
            $alertSent = $this->sendFailedLoginAlert($request, $targetUser, $loginInput, 'rate_limit_exceeded', true);

            AdminSecurityLog::record([
                'user_id' => ($targetUser && $targetUser->role === 'admin') ? $targetUser->id : null,
                'email_input' => $loginInput,
                'event_type' => 'rate_limited',
                'status' => 'warning',
                'reason' => 'rate_limit_exceeded',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'alert_sent' => $alertSent,
            ]);

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Too many failed login attempts. Please try again in ' . ceil($seconds / 60) . ' minute(s).');
        }

        $user = User::where('email', $loginInput)
            ->orWhere('username', $loginInput)
            ->first();

        $valid = $user
            && $user->role === 'admin'
            && $user->status === 'active'
            && Hash::check((string) $request->input('password'), (string) $user->password);

        if (!$valid) {
            RateLimiter::hit($accountKey, 900); // 15-minute lockout window
            RateLimiter::hit($ipKey, 900);

            $reason = !$user ? 'not_found' : ($user->role !== 'admin' ? 'non_admin' : ($user->status !== 'active' ? 'inactive_status' : 'bad_password'));

            Log::warning('Failed admin login attempt', [
                'input' => $loginInput,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'reason' => $reason,
            ]);

            $alertSent = $this->sendFailedLoginAlert($request, $user, $loginInput, $reason);

            AdminSecurityLog::record([
                'user_id' => ($user && $user->role === 'admin') ? $user->id : null,
                'email_input' => $loginInput,
                'event_type' => 'login_failed',
                'status' => 'failed',
                'reason' => $reason,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'alert_sent' => $alertSent,
            ]);

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Invalid credentials.');
        }

        RateLimiter::clear($accountKey);

        // Never persist admin sessions via remember-me cookies
        Auth::login($user, false);
        $request->session()->regenerate();
        $request->session()->put('admin_last_activity', time());
        $request->session()->put('admin_login_ip', $request->ip());

        $require2fa = SiteSetting::isAdminTwoFactorEnabled();

        if ($require2fa) {
            $request->session()->put('admin_2fa_verified', false);
            $this->issueTwoFactorCode($request, $user);

            return redirect()->route('admin.2fa.show');
        }

        $request->session()->put('admin_2fa_verified', true);
        $this->recordSuccessfulAdminLogin($request, $user);

        return redirect()->route('admin.dashboard')->with([
            'message' => 'Admin login successful',
            'alert-type' => 'success',
        ]);
    }

    public function showTwoFactor(Request $request)
    {
        $this->checkIpAllowlist($request);

        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('admin.login');
        }

        if (!SiteSetting::isAdminTwoFactorEnabled()) {
            $request->session()->put('admin_2fa_verified', true);
            return redirect()->route('admin.dashboard');
        }

        if ($request->session()->get('admin_2fa_verified', false)) {
            return redirect()->route('admin.dashboard');
        }

        $email = (string) Auth::user()->email;
        $parts = explode('@', $email);
        $maskedEmail = count($parts) === 2
            ? substr($parts[0], 0, 2) . str_repeat('*', max(2, strlen($parts[0]) - 2)) . '@' . $parts[1]
            : '***';

        return view('back.admin.verify_2fa', compact('maskedEmail'));
    }

    public function verifyTwoFactor(Request $request)
    {
        $this->checkIpAllowlist($request);

        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('admin.login');
        }

        if (!SiteSetting::isAdminTwoFactorEnabled()) {
            $request->session()->put('admin_2fa_verified', true);
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = Auth::user();
        $hash = $request->session()->get('admin_2fa_code_hash');
        $expiresAt = (int) $request->session()->get('admin_2fa_expires_at', 0);
        $attempts = (int) $request->session()->get('admin_2fa_attempts', 0);

        if (!$hash || time() > $expiresAt) {
            return back()->with('error', 'Verification code has expired. Please click Resend Code.');
        }

        if ($attempts >= 5) {
            Log::warning('Admin 2FA max attempts exceeded; forcing logout', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
            ]);

            $alertSent = $this->sendFailedLoginAlert($request, $user, (string) $user->email, 'max_otp_attempts', true);

            AdminSecurityLog::record([
                'user_id' => $user->id,
                'email_input' => $user->email,
                'event_type' => 'two_factor_locked',
                'status' => 'warning',
                'reason' => 'max_otp_attempts',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'alert_sent' => $alertSent,
            ]);

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->with('error', 'Too many invalid verification attempts. Please sign in again.');
        }

        if (!Hash::check((string) $request->input('code'), $hash)) {
            $request->session()->put('admin_2fa_attempts', $attempts + 1);
            Log::warning('Invalid admin 2FA code attempt', [
                'user_id' => $user->id,
                'ip' => $request->ip(),
                'attempt' => $attempts + 1,
            ]);

            AdminSecurityLog::record([
                'user_id' => $user->id,
                'email_input' => $user->email,
                'event_type' => 'two_factor_failed',
                'status' => 'failed',
                'reason' => 'invalid_otp',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'alert_sent' => false,
            ]);

            return back()->with('error', 'Invalid verification code. Please check your email and try again.');
        }

        // Verified! Clear OTP state and mark session verified
        $request->session()->forget(['admin_2fa_code_hash', 'admin_2fa_expires_at', 'admin_2fa_attempts']);
        $request->session()->regenerate();
        $request->session()->put('admin_2fa_verified', true);
        $request->session()->put('admin_last_activity', time());

        $this->recordSuccessfulAdminLogin($request, $user);

        return redirect()->route('admin.dashboard')->with([
            'message' => 'Admin verification successful',
            'alert-type' => 'success',
        ]);
    }

    public function resendTwoFactor(Request $request)
    {
        $this->checkIpAllowlist($request);

        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('admin.login');
        }

        if (!SiteSetting::isAdminTwoFactorEnabled()) {
            $request->session()->put('admin_2fa_verified', true);
            return redirect()->route('admin.dashboard');
        }

        $resendKey = 'admin_2fa_resend:' . Auth::id() . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($resendKey, 1)) {
            $seconds = RateLimiter::availableIn($resendKey);
            return back()->with('error', 'Please wait ' . $seconds . ' seconds before requesting another code.');
        }

        RateLimiter::hit($resendKey, 60);
        $this->issueTwoFactorCode($request, Auth::user());

        return back()->with('status', 'A fresh 6-digit verification code has been sent to your email.');
    }

    protected function issueTwoFactorCode(Request $request, User $user): void
    {
        $code = (string) random_int(100000, 999999);
        $request->session()->put('admin_2fa_code_hash', Hash::make($code));
        $request->session()->put('admin_2fa_expires_at', time() + 300); // 5 minutes
        $request->session()->put('admin_2fa_attempts', 0);

        if (config('app.env') === 'local') {
            Log::info('Local Admin 2FA OTP Code', [
                'email' => $user->email,
                'code' => $code,
            ]);
        }

        try {
            $data = [
                'name' => $user->name,
                'code' => $code,
                'ip' => $request->ip(),
            ];

            Mail::send('emails.admin_2fa_code', $data, function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Smart Groceries Admin Verification Code');
            });
        } catch (\Throwable $e) {
            Log::error('Failed to send admin 2FA OTP email: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);
        }
    }

    protected function recordSuccessfulAdminLogin(Request $request, User $user): void
    {
        $ip = (string) $request->ip();
        $ua = (string) $request->userAgent();

        Log::info('Admin login succeeded', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $ip,
            'user_agent' => $ua,
            'time' => now()->toDateTimeString(),
        ]);

        // Track whether this IP is new or recognized for this admin
        $cacheKey = 'admin_known_ips_' . $user->id;
        $knownIps = Cache::get($cacheKey, []);
        $isNewIp = !in_array($ip, $knownIps, true);

        if ($isNewIp) {
            $knownIps[] = $ip;
            Cache::put($cacheKey, array_slice($knownIps, -10), now()->addDays(90));
        }

        // Always send sign-in alert email on every admin login
        $alertSent = false;
        if (!empty($user->email)) {
            try {
                $alertData = [
                    'name' => $user->name,
                    'email' => $user->email,
                    'ip' => $ip,
                    'ua' => $ua,
                    'is_new_ip' => $isNewIp,
                    'time' => now()->toDayDateTimeString(),
                ];

                Mail::send('emails.admin_login_alert', $alertData, function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('Security Alert: New Admin Dashboard Sign-In');
                });
                $alertSent = true;
            } catch (\Throwable $e) {
                Log::error('Failed to send admin login alert email: ' . $e->getMessage());
            }
        }

        AdminSecurityLog::record([
            'user_id' => $user->id,
            'email_input' => $user->email,
            'event_type' => 'login_success',
            'status' => 'success',
            'reason' => $isNewIp ? 'new_ip' : 'recognized_ip',
            'ip_address' => $ip,
            'user_agent' => $ua,
            'alert_sent' => $alertSent,
        ]);
    }

    /**
     * Notify target admin (or Super Admin / Developer recipients) on failed or locked-out login attempts.
     */
    protected function sendFailedLoginAlert(
        Request $request,
        ?User $targetUser,
        string $loginInput,
        string $reason,
        bool $bypassCooldown = false
    ): bool {
        $ip = (string) $request->ip();
        $ua = (string) $request->userAgent();

        $cooldownKey = 'admin_failed_alert_cd:' . md5(Str::lower($loginInput) . '|' . $ip);
        if (!$bypassCooldown && Cache::has($cooldownKey)) {
            return false;
        }

        $recipients = collect();
        if ($targetUser && $targetUser->role === 'admin' && !empty($targetUser->email)) {
            $recipients = collect([$targetUser]);
        } else {
            $recipients = User::orderAlertAdmins();
            if ($recipients->isEmpty()) {
                $recipients = User::query()
                    ->where('role', 'admin')
                    ->where('status', 'active')
                    ->whereNotNull('email')
                    ->where('email', '!=', '')
                    ->limit(5)
                    ->get();
            }
        }

        if ($recipients->isEmpty()) {
            return false;
        }

        $anySent = false;
        $reasonLabel = AdminSecurityLog::formatReason($reason);

        foreach ($recipients as $recipient) {
            try {
                $alertData = [
                    'recipient_name' => $recipient->name ?: 'Admin',
                    'input' => $loginInput,
                    'reason_label' => $reasonLabel,
                    'ip' => $ip,
                    'ua' => $ua,
                    'time' => now()->toDayDateTimeString(),
                ];

                Mail::send('emails.admin_failed_login_alert', $alertData, function ($message) use ($recipient) {
                    $message->to($recipient->email)
                        ->subject('Security Alert: Failed Admin Sign-In Attempt');
                });
                $anySent = true;
            } catch (\Throwable $e) {
                Log::error('Failed to send failed admin login alert email: ' . $e->getMessage(), [
                    'recipient_email' => $recipient->email ?? null,
                ]);
            }
        }

        if ($anySent && !$bypassCooldown) {
            Cache::put($cooldownKey, 1, now()->addSeconds(60));
        }

        return $anySent;
    }
}
