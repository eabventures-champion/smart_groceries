<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use DB;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'photo',
        'phone',
        'address',
        'vendor_shop_info',
        'vendor_join',
        'last_seen',
        'referred_by',
        'referral_code',
        'year_of_admission',
        'year_of_completion',
        'institution',
        'hall',
        'location',
        'resident_type',
        'status_identity',
        'student_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // User Active Now 
    public function user_online(){
        return Cache::has('user-is-online' . $this->id);
    }

    /**
     * Check whether this admin user holds the Developer role (case-insensitive)
     * or explicit maintenance.manage permission.
     */
    public function isDeveloper(): bool
    {
        if ($this->role !== 'admin') {
            return false;
        }

        $roleNames = $this->roles->pluck('name')->map(fn ($name) => strtolower(trim((string) $name)));
        if ($roleNames->contains('developer')) {
            return true;
        }

        try {
            return $this->hasPermissionTo('maintenance.manage');
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Fetch active admin recipients holding Super Administrator or Developer roles.
     */
    public static function orderAlertAdmins(): Collection
    {
        return static::query()
            ->where('role', 'admin')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->whereHas('roles', function ($query) {
                $query->whereRaw('LOWER(TRIM(name)) IN (?, ?)', ['super administrator', 'developer']);
            })
            ->get()
            ->unique(fn (self $user) => strtolower(trim($user->email)))
            ->values();
    }

    /**
     * Determine whether this admin holds the Developer or Super Administrator role.
     */
    public function canSendBulkClientEmails(): bool
    {
        if ($this->role !== 'admin') {
            return false;
        }

        $roleNames = $this->roles->pluck('name')->map(fn ($name) => strtolower(trim((string) $name)));

        return $roleNames->contains('developer') || $roleNames->contains('super administrator');
    }

    public static function getpermissionGroups(){
        $permission_groups = DB::table('permissions')->select('group_name')->groupBy('group_name')->get();
        return $permission_groups;
    }

    public static function getpermissionByGroupName($group_name){
        $permissions = DB::table('permissions')
                        ->select('name', 'id')
                        ->where('group_name', $group_name)
                        ->get();
        return $permissions;
    }

    public static function roleHasPermissions($role, $permissions){

        $hasPermission = true;
        foreach($permissions as $permission){
            if (!$role->hasPermissionTo($permission->name)) {
                $hasPermission = false;
                return $hasPermission;
            }
            return $hasPermission;
        } 

    }

    // Affiliate Relationships
    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function affiliateReferrals()
    {
        return $this->hasMany(AffiliateReferral::class, 'referrer_id');
    }

    public function affiliatePayouts()
    {
        return $this->hasMany(AffiliatePayout::class, 'user_id');
    }

    public function getAffiliateTotalEarned(): float
    {
        $siteSetting = \App\Models\SiteSetting::find(1);
        $isPartner = ($this->is_partner || $this->status_identity === 'partner');
        
        $referredUserIds = \App\Models\User::where('referred_by', $this->id)->pluck('id');
        $qualifyingCount = \App\Models\Order::whereIn('user_id', $referredUserIds)->distinct('user_id')->count('user_id');

        if ($qualifyingCount == 0) {
            return 0.00;
        }

        if ($isPartner) {
            $partnerAmount = (float)($siteSetting->partner_referral_amount ?? 3.00);
            return $qualifyingCount * $partnerAmount;
        } else {
            $t1 = (float)($siteSetting->referral_tier1_amount ?? 3.00);
            $t2 = (float)($siteSetting->referral_tier2_amount ?? 4.00);
            $t3 = (float)($siteSetting->referral_tier3_amount ?? 5.00);

            $tieredEarned = 0.00;
            for ($i = 1; $i <= $qualifyingCount; $i++) {
                if ($i <= 50) {
                    $tieredEarned += $t1;
                } elseif ($i <= 100) {
                    $tieredEarned += $t2;
                } else {
                    $tieredEarned += $t3;
                }
            }

            return $tieredEarned;
        }
    }

    public function getAffiliateTotalRedrawal(): float
    {
        return (float)\App\Models\AffiliatePayout::where('user_id', $this->id)
            ->where('status', 'completed')
            ->sum('amount');
    }

    public function getAffiliateCurrentBalance(): float
    {
        $totalEarned = $this->getAffiliateTotalEarned();
        $totalRedrawal = $this->getAffiliateTotalRedrawal();
        $pendingPayouts = (float)\App\Models\AffiliatePayout::where('user_id', $this->id)->where('status', 'pending')->sum('amount');
        return max(0.00, $totalEarned - $totalRedrawal - $pendingPayouts);
    }

    // Helper to generate dynamic unique referral code
    public static function generateReferralCode($username)
    {
        $base = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $username), 0, 5));
        if (empty($base)) {
            $base = 'SG';
        }
        $code = 'SG-' . $base . rand(100, 999);
        while (self::where('referral_code', $code)->exists()) {
            $code = 'SG-' . $base . rand(100, 999);
        }
        return $code;
    }

    // ── Student Status Helpers ──────────────────────────────

    /**
     * Check if student is still active (completion year hasn't passed).
     */
    public function isExistingStudent(): bool
    {
        if (!$this->year_of_completion) {
            return false;
        }
        return (int) $this->year_of_completion >= (int) date('Y');
    }

    /**
     * Check if student has completed (completion year has passed).
     */
    public function isCompletedStudent(): bool
    {
        if (!$this->year_of_completion) {
            return false;
        }
        return (int) $this->year_of_completion < (int) date('Y');
    }

    /**
     * Dynamic accessor: get the student status label.
     */
    public function getStudentStatusAttribute(): string
    {
        if (!$this->year_of_completion) {
            return 'unknown';
        }
        return $this->isExistingStudent() ? 'existing' : 'completed';
    }

    /**
     * Generate a unique non-student ID.
     * Non-students: SG-NST-{year}-{5digits}
     */
    public static function generateNonStudentId($year = null)
    {
        $year = $year ?? (int) date('Y');
        $prefix = 'SG-NST';

        // Count existing non-students with same prefix and year for sequential numbering
        $count = self::where('student_id', 'LIKE', $prefix . '-' . $year . '-%')->count();
        $sequence = str_pad($count + 1, 5, '0', STR_PAD_LEFT);

        $code = $prefix . '-' . $year . '-' . $sequence;

        // Ensure uniqueness
        while (self::where('student_id', $code)->exists()) {
            $count++;
            $sequence = str_pad($count + 1, 5, '0', STR_PAD_LEFT);
            $code = $prefix . '-' . $year . '-' . $sequence;
        }

        return $code;
    }

    /**
     * Generate a unique student ID.
     * Existing students: SG-STU-{admissionYear}-{5digits}
     * Completed students: SG-ALM-{admissionYear}-{5digits}
     */
    public static function generateStudentId($yearOfAdmission, $yearOfCompletion)
    {
        $currentYear = (int) date('Y');
        $prefix = ((int) $yearOfCompletion >= $currentYear) ? 'SG-STU' : 'SG-ALM';

        // Count existing students with same prefix and admission year for sequential numbering
        $count = self::where('student_id', 'LIKE', $prefix . '-' . $yearOfAdmission . '-%')->count();
        $sequence = str_pad($count + 1, 5, '0', STR_PAD_LEFT);

        $studentId = $prefix . '-' . $yearOfAdmission . '-' . $sequence;

        // Ensure uniqueness
        while (self::where('student_id', $studentId)->exists()) {
            $count++;
            $sequence = str_pad($count + 1, 5, '0', STR_PAD_LEFT);
            $studentId = $prefix . '-' . $yearOfAdmission . '-' . $sequence;
        }

        return $studentId;
    }

    /**
     * Refresh student / user ID prefix when status changes or ensure ID exists.
     * Called on dashboard load to keep IDs in sync.
     */
    public function refreshStudentId(): void
    {
        if ($this->status_identity === 'non-student') {
            if (!$this->student_id) {
                $year = $this->created_at ? (int)$this->created_at->format('Y') : (int)date('Y');
                $this->student_id = self::generateNonStudentId($year);
                $this->save();
            }
            return;
        }

        if (!$this->student_id || !$this->year_of_completion) {
            return;
        }

        $currentPrefix = substr($this->student_id, 0, 6); // SG-STU or SG-ALM
        $expectedPrefix = $this->isExistingStudent() ? 'SG-STU' : 'SG-ALM';

        if ($currentPrefix !== $expectedPrefix) {
            // Replace prefix, keep the rest of the ID
            $newId = $expectedPrefix . substr($this->student_id, 6);

            // Check for collision
            if (self::where('student_id', $newId)->where('id', '!=', $this->id)->exists()) {
                // Generate a fresh ID if collision
                $newId = self::generateStudentId($this->year_of_admission, $this->year_of_completion);
            }

            $this->student_id = $newId;
            $this->save();
        }
    }
}

