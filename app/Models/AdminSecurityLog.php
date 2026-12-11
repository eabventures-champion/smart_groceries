<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class AdminSecurityLog extends Model
{
    protected $table = 'admin_security_logs';

    protected $fillable = [
        'user_id',
        'email_input',
        'event_type',
        'status',
        'reason',
        'ip_address',
        'user_agent',
        'alert_sent',
    ];

    protected $casts = [
        'alert_sent' => 'boolean',
    ];

    /**
     * Associated admin user (when matched).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Safely record an admin security audit event without breaking auth if migrations are pending.
     */
    public static function record(array $attributes): ?self
    {
        try {
            if (!Schema::hasTable('admin_security_logs')) {
                return null;
            }

            return static::create([
                'user_id' => $attributes['user_id'] ?? null,
                'email_input' => isset($attributes['email_input']) ? mb_substr((string) $attributes['email_input'], 0, 190) : null,
                'event_type' => (string) ($attributes['event_type'] ?? 'login_failed'),
                'status' => (string) ($attributes['status'] ?? 'info'),
                'reason' => isset($attributes['reason']) ? mb_substr((string) $attributes['reason'], 0, 100) : null,
                'ip_address' => isset($attributes['ip_address']) ? mb_substr((string) $attributes['ip_address'], 0, 45) : null,
                'user_agent' => $attributes['user_agent'] ?? null,
                'alert_sent' => (bool) ($attributes['alert_sent'] ?? false),
            ]);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Human-readable event title.
     */
    public function getEventLabelAttribute(): string
    {
        return match ($this->event_type) {
            'login_success' => 'Sign-In Succeeded',
            'login_failed' => 'Login Failed',
            'rate_limited' => 'Rate Limited',
            'ip_blocked' => 'IP Blocked',
            'two_factor_failed' => '2FA Code Invalid',
            'two_factor_locked' => '2FA Locked Out',
            'two_factor_toggled' => '2FA Setting Updated',
            default => ucfirst(str_replace('_', ' ', (string) $this->event_type)),
        };
    }

    /**
     * Human-readable reason label.
     */
    public function getReasonLabelAttribute(): string
    {
        return self::formatReason($this->reason);
    }

    /**
     * Format a raw reason code into readable text.
     */
    public static function formatReason(?string $reason): string
    {
        if ($reason === null || trim($reason) === '') {
            return '—';
        }

        return match ($reason) {
            'new_ip' => 'New / unrecognized IP',
            'recognized_ip' => 'Recognized IP',
            'bad_password' => 'Incorrect password',
            'not_found' => 'Account not found',
            'non_admin' => 'Non-admin account',
            'inactive_status' => 'Inactive admin account',
            'rate_limit_exceeded' => 'Too many failed attempts',
            'ip_allowlist_blocked' => 'Blocked by IP allowlist',
            'invalid_otp' => 'Invalid 6-digit 2FA code',
            'max_otp_attempts' => 'Max 2FA attempts exceeded',
            '2fa_enabled' => 'Admin 2FA enabled',
            '2fa_disabled' => 'Admin 2FA disabled',
            default => ucfirst(str_replace('_', ' ', $reason)),
        };
    }

    /**
     * Concise browser + OS summary parsed from raw user-agent string.
     */
    public function getDeviceSummaryAttribute(): string
    {
        $ua = trim((string) ($this->user_agent ?? ''));
        if ($ua === '') {
            return 'Unknown';
        }

        if (stripos($ua, 'Symfony') !== false) {
            return 'Symfony Test Client';
        }

        $browser = 'Browser';
        if (stripos($ua, 'Edg/') !== false || stripos($ua, 'Edge/') !== false) {
            $browser = 'Edge';
        } elseif (stripos($ua, 'OPR/') !== false || stripos($ua, 'Opera') !== false) {
            $browser = 'Opera';
        } elseif (stripos($ua, 'Chrome/') !== false && stripos($ua, 'Chromium') === false) {
            $browser = 'Chrome';
        } elseif (stripos($ua, 'Firefox/') !== false) {
            $browser = 'Firefox';
        } elseif (stripos($ua, 'Safari/') !== false && stripos($ua, 'Chrome/') === false) {
            $browser = 'Safari';
        } elseif (stripos($ua, 'curl/') !== false) {
            $browser = 'cURL';
        }

        $os = '';
        if (stripos($ua, 'iPhone') !== false) {
            $os = 'iPhone';
        } elseif (stripos($ua, 'iPad') !== false) {
            $os = 'iPad';
        } elseif (stripos($ua, 'Android') !== false) {
            $os = 'Android';
        } elseif (stripos($ua, 'Windows') !== false) {
            $os = 'Windows';
        } elseif (stripos($ua, 'Macintosh') !== false || stripos($ua, 'Mac OS') !== false) {
            $os = 'macOS';
        } elseif (stripos($ua, 'Linux') !== false) {
            $os = 'Linux';
        }

        return $os !== '' ? ($browser . ' on ' . $os) : $browser;
    }
}
