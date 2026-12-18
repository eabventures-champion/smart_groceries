<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    use HasFactory;
    protected $guarded = [];

    public static function cached()
    {
        return \Illuminate\Support\Facades\Cache::remember('site_setting_1', 86400, function () {
            return self::find(1);
        });
    }

    protected static function booted()
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('site_setting_1');
        });
        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('site_setting_1');
        });
    }

    /**
     * Default topbar announcement messages.
     *
     * @return array<int, string>
     */
    public static function defaultTopbarAnnouncements(): array
    {
        return [
            'Trusted by every household',
            'A grocery delivery service that doesn’t hurt your wallet',
            'You need it, we deliver it',
            'Your fast and friendly grocery delivery service',
            'Let us be your shopping cart',
        ];
    }

    /**
     * Retrieve configured topbar announcement messages with default fallback.
     *
     * @return array<int, string>
     */
    public static function getTopbarAnnouncements(): array
    {
        $setting = self::cached();
        $raw = $setting?->topbar_announcements ?? null;

        if (is_string($raw) && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $cleaned = array_values(array_filter(
                    array_map(fn ($item) => trim((string) $item), $decoded),
                    fn (string $item) => $item !== ''
                ));

                if (!empty($cleaned)) {
                    return $cleaned;
                }
            }
        }

        return self::defaultTopbarAnnouncements();
    }

    public static function getAffiliateTerms()
    {
        $setting = self::cached();
        $custom = $setting && isset($setting->affiliate_terms) ? trim((string) $setting->affiliate_terms) : '';

        if ($custom !== '') {
            return $custom;
        }

        return "1. Eligibility\nAll registered Smart Groceries & Delivery customers and campus partners are eligible to participate in the Affiliate Programme using their unique referral link or code.\n\n2. Earning Commissions\nReferral commissions are credited to your Affiliate Wallet once a newly referred friend signs up with your link or code and completes their first qualifying order.\n\n3. Withdrawals & Payouts\nYou may request a Mobile Money (MoMo) withdrawal once your wallet balance reaches the minimum payout threshold of GHc 50.00. Payout requests are reviewed and processed by the admin team.\n\n4. Fair Use Policy\nSelf-referrals, duplicate accounts, or fraudulent activity are strictly prohibited and may result in forfeiture of earned rewards.\n\n5. Updates to Terms\nSmart Groceries & Delivery reserves the right to update these terms or commission rates at any time. (Temporary message — editable from Admin Site Settings.)";
    }

    /**
     * Get the minimum order amount threshold for delivery.
     *
     * @return float
     */
    public static function getMinOrderAmount()
    {
        $setting = self::cached();
        return $setting && $setting->min_order_amount !== null 
            ? (float)$setting->min_order_amount 
            : 50.00;
    }

    /**
     * Calculate delivery fee based on order amount and student status.
     *
     * @param float $orderAmount
     * @param bool $isStudent
     * @return float
     */
    public static function calculateDeliveryFee($orderAmount, $isStudent)
    {
        $setting = self::cached();
        if (!$setting) {
            return 0.00;
        }

        $minOrder = self::getMinOrderAmount();

        if ($orderAmount >= $minOrder && $orderAmount < 150) {
            return $isStudent 
                ? (float)($setting->student_flat_fee ?? 15.00) 
                : (float)($setting->non_student_flat_fee ?? 20.00);
        } elseif ($orderAmount >= 150) {
            $percent = $isStudent 
                ? (float)($setting->student_percent_fee ?? 10.00) 
                : (float)($setting->non_student_percent_fee ?? 12.50);
            return ($orderAmount * $percent) / 100;
        }

        return 0.00;
    }

    /**
     * Get active delivery days as an array of Carbon day numbers (1 = Mon, ..., 7 = Sun).
     * Default: [1, 4, 6] (Monday, Thursday, Saturday).
     *
     * @return array
     */
    public static function getDeliveryDays()
    {
        $setting = self::cached();
        if ($setting && !empty($setting->delivery_days)) {
            $days = array_filter(array_map('intval', explode(',', $setting->delivery_days)));
            if (!empty($days)) {
                return array_values($days);
            }
        }
        return [1, 4, 6];
    }

    /**
     * Get delivery cutoff time as array [hour, minute]. Default: [11, 0].
     *
     * @return array
     */
    public static function getDeliveryCutoffTime()
    {
        $setting = self::cached();
        if ($setting && !empty($setting->delivery_cutoff_time)) {
            $parts = explode(':', $setting->delivery_cutoff_time);
            $hour = isset($parts[0]) ? (int)$parts[0] : 11;
            $minute = isset($parts[1]) ? (int)$parts[1] : 0;
            return [$hour, $minute];
        }
        return [11, 0];
    }

    /**
     * Get formatted delivery days text string (e.g., "Mondays, Thursdays, and Saturdays").
     *
     * @return string
     */
    public static function getDeliveryDaysFormatted()
    {
        $days = self::getDeliveryDays();
        $map = [
            1 => 'Mondays',
            2 => 'Tuesdays',
            3 => 'Wednesdays',
            4 => 'Thursdays',
            5 => 'Fridays',
            6 => 'Saturdays',
            7 => 'Sundays',
        ];
        $names = array_map(fn($d) => $map[$d] ?? '', $days);
        $names = array_filter($names);
        
        if (count($names) === 1) {
            return reset($names);
        }
        if (count($names) === 2) {
            return implode(' and ', $names);
        }
        $last = array_pop($names);
        return implode(', ', $names) . ', and ' . $last;
    }

    /**
     * Get formatted cutoff time string (e.g. "11:00 AM").
     *
     * @return string
     */
    public static function getCutoffTimeFormatted()
    {
        list($hour, $minute) = self::getDeliveryCutoffTime();
        return \Carbon\Carbon::createFromTime($hour, $minute)->format('g:i A');
    }

    /**
     * Process affiliate referral commission for a user's first purchase.
     * Commission is paid ONLY on the user's first purchase.
     *
     * @param \App\Models\User $orderUser
     * @param float $totalOrderAmount
     * @return float|null
     */
    public static function processReferralCommissionOnFirstPurchase($orderUser, $totalOrderAmount = 0.00)
    {
        $setting = self::find(1);
        if ($setting && !$setting->enable_affiliate_program) {
            return null;
        }

        if (!$orderUser || !$orderUser->referred_by) {
            return null;
        }

        $referrer = User::find($orderUser->referred_by);
        if (!$referrer) {
            return null;
        }

        // Commission is paid ONLY on the user's first purchase
        $alreadyEarned = \App\Models\AffiliateReferral::where('referred_id', $orderUser->id)->exists();
        if ($alreadyEarned) {
            return null;
        }

        $setting = self::find(1);
        $isPartner = ($referrer->is_partner || $referrer->status_identity === 'partner');

        if ($isPartner) {
            // Partners earn dynamic partner referral amount (default GHc 3.00) upon customer's first purchase
            $commission = (float)($setting->partner_referral_amount ?? 3.00);
        } else {
            // Cumulative Tiered commission structure for students/users
            $previousCount = \App\Models\AffiliateReferral::where('referrer_id', $referrer->id)->count();
            $referralIndex = $previousCount + 1;

            $t1 = (float)($setting->referral_tier1_amount ?? 3.00); // 1-50
            $t2 = (float)($setting->referral_tier2_amount ?? 4.00); // 51-100
            $t3 = (float)($setting->referral_tier3_amount ?? 5.00); // 101+

            if ($referralIndex <= 50) {
                $commission = $t1;
            } elseif ($referralIndex <= 100) {
                $commission = $t2;
            } else {
                $commission = $t3;
            }
        }

        // Create log entry in AffiliateReferral table
        \App\Models\AffiliateReferral::create([
            'referrer_id' => $referrer->id,
            'referred_id' => $orderUser->id,
            'commission_earned' => $commission
        ]);

        // Credit to referrer's balance
        $referrer->referral_balance += $commission;
        $referrer->save();

        return $commission;
    }

    /**
     * Determine whether admin two-factor authentication is currently enabled.
     * Disabled by default; managed by admins with the Developer role.
     */
    public static function isAdminTwoFactorEnabled(): bool
    {
        $setting = self::cached();
        return (bool) ($setting?->admin_2fa_enabled ?? false);
    }

    /**
     * Retrieve the current admin 2FA setting state and audit metadata.
     *
     * @return array{enabled: bool, updated_by: ?string, updated_at: mixed}
     */
    public static function getAdminTwoFactorState(): array
    {
        $setting = self::cached();

        return [
            'enabled' => (bool) ($setting?->admin_2fa_enabled ?? false),
            'updated_by' => $setting?->admin_2fa_updated_by ?? null,
            'updated_at' => $setting?->admin_2fa_updated_at ?? null,
        ];
    }

    private static function testimonialSummaryPillFallbackPath(): string
    {
        return storage_path('framework/testimonial_summary_pill.json');
    }

    /**
     * Determine whether the homepage testimonials rating & verified deliveries summary pill should be shown.
     */
    public static function showTestimonialSummaryPill(): bool
    {
        try {
            if (Schema::hasTable('site_settings') && Schema::hasColumn('site_settings', 'show_testimonial_summary_pill')) {
                $setting = self::cached();
                return (bool) ($setting?->show_testimonial_summary_pill ?? true);
            }
        } catch (\Throwable $e) {
            // Fall back to file state below
        }

        $fallbackPath = self::testimonialSummaryPillFallbackPath();
        if (is_file($fallbackPath)) {
            $decoded = json_decode((string) @file_get_contents($fallbackPath), true);
            if (is_array($decoded) && array_key_exists('show', $decoded)) {
                return (bool) $decoded['show'];
            }
        }

        return true;
    }

    /**
     * Persist whether the homepage testimonials rating & verified deliveries summary pill is shown.
     */
    public static function setTestimonialSummaryPill(bool $show): void
    {
        $fallbackPath = self::testimonialSummaryPillFallbackPath();
        $savedToDb = false;

        try {
            if (Schema::hasTable('site_settings')) {
                if (!Schema::hasColumn('site_settings', 'show_testimonial_summary_pill')) {
                    try {
                        Schema::table('site_settings', function (Blueprint $table) {
                            $table->boolean('show_testimonial_summary_pill')->default(true);
                        });
                    } catch (\Throwable $e) {
                        // Fall back to JSON file if ALTER TABLE is not permitted
                    }
                }

                if (Schema::hasColumn('site_settings', 'show_testimonial_summary_pill')) {
                    $setting = self::firstOrNew(['id' => 1]);
                    $setting->show_testimonial_summary_pill = $show;
                    $setting->save();
                    $savedToDb = true;

                    if (is_file($fallbackPath)) {
                        @unlink($fallbackPath);
                    }
                }
            }
        } catch (\Throwable $e) {
            $savedToDb = false;
        }

        if (!$savedToDb) {
            $dir = dirname($fallbackPath);
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            @file_put_contents($fallbackPath, json_encode([
                'show' => $show,
                'updated_at' => now()->toIso8601String(),
            ]));
        }

        Cache::forget('site_setting_1');
        Cache::forget('home_student_testimonials');
    }
}
