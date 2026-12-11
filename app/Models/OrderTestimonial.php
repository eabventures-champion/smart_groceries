<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class OrderTestimonial extends Model
{
    use HasFactory;

    protected $table = 'order_testimonials';

    protected $fillable = [
        'order_id',
        'user_id',
        'rating',
        'comment',
        'display_name',
        'campus_label',
        'status',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'rating' => 'integer',
        'approved_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('home_student_testimonials');
        });

        static::deleted(function () {
            Cache::forget('home_student_testimonials');
        });
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    /**
     * Format a full name into privacy-safe First Name + Last Initial (e.g. "Esther E.").
     */
    public static function formatPublicName(?string $rawName): string
    {
        $clean = trim((string) ($rawName ?? ''));
        if ($clean === '') {
            return 'Verified Student';
        }

        $parts = preg_split('/\s+/', $clean) ?: [];
        if (count($parts) >= 2) {
            return $parts[0] . ' ' . strtoupper(substr($parts[count($parts) - 1], 0, 1)) . '.';
        }

        return $parts[0];
    }

    public function getPublicNameAttribute(): string
    {
        if (!empty($this->display_name)) {
            return trim((string) $this->display_name);
        }

        return self::formatPublicName(optional($this->user)->name);
    }

    public function getPublicCampusAttribute(): string
    {
        if (!empty($this->campus_label)) {
            return trim((string) $this->campus_label);
        }

        return 'Verified Campus Customer';
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', $this->public_name) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $clean = preg_replace('/[^A-Za-z0-9]/', '', $part);
            if ($clean !== '') {
                $initials .= strtoupper(substr($clean, 0, 1));
            }
        }

        return $initials !== '' ? $initials : 'SG';
    }
}
