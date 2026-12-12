<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkRequest extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'preferred_delivery_date' => 'date',
        'quoted_subtotal' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'quoted_total' => 'decimal:2',
        'quoted_at' => 'datetime',
        'accepted_at' => 'datetime',
        'paid_at' => 'datetime',
        'delivered_at' => 'datetime',
        'delivery_rating' => 'integer',
    ];

    public const STATUSES = [
        'request_submitted' => 'Request Submitted',
        'under_review' => 'Under Review',
        'quotation_prepared' => 'Quotation Prepared',
        'quotation_sent' => 'Quotation Sent',
        'awaiting_confirmation' => 'Awaiting Confirmation',
        'payment_confirmed' => 'Payment Confirmed',
        'order_processing' => 'Order Processing',
        'ready_for_delivery' => 'Ready for Delivery',
        'delivered' => 'Delivered',
    ];

    public const ORDER_TYPES = [
        'Hostel / Hall',
        'Student Association / Club',
        'Department',
        'Event',
        'Monthly Essentials',
        'Institutional Order',
        'Other',
    ];

    public const VALUE_TIERS = [
        'GHS 500 – GHS 999' => 'Bulk Saver (GHS 500 – GHS 999)',
        'GHS 1,000 – GHS 1,999' => 'Bulk Plus (GHS 1,000 – GHS 1,999)',
        'GHS 2,000+' => 'Bulk Max (GHS 2,000+)',
    ];

    public const UNITS = [
        'Pack',
        'Carton',
        'Bag',
        'Bottle',
        'Piece',
        'Box',
        'Kilogram',
        'Other',
    ];

    public const QUANTITY_RANGES = [
        'Minimum available quantity',
        'Medium quantity',
        'My requested quantity',
        'Higher quantity if the unit price is better',
    ];

    public const DELIVERY_METHODS = [
        'SG Delivery',
        'Collection',
        'To be discussed',
    ];

    public const TURNAROUNDS = [
        'As soon as possible',
        'Within 24 hours',
        'Within 48 hours',
    ];

    public const OPTION_LABELS = [
        'A' => 'Minimum available bulk quantity',
        'B' => 'Medium bulk quantity',
        'C' => "Customer's requested quantity",
        'D' => 'Higher quantity (better unit rate)',
    ];

    public const ADMIN_OPTION_LABELS = [
        'A' => 'Minimum bulk quantity we can supply to customer',
        'B' => 'Medium bulk quantity option to offer customer',
        'C' => "Customer's requested quantity",
        'D' => 'Higher quantity with a better unit rate for customer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(BulkRequestItem::class, 'bulk_request_id', 'id');
    }

    public function quoteOptions()
    {
        return $this->hasMany(BulkQuoteOption::class, 'bulk_request_id', 'id')
            ->orderBy('bulk_request_item_id')
            ->orderBy('item_label')
            ->orderBy('option_code');
    }

    public function sentQuotations()
    {
        return $this->hasMany(BulkSentQuotation::class, 'bulk_request_id', 'id')
            ->orderByDesc('version')
            ->orderByDesc('id');
    }

    public static function generateQuoteNo(): string
    {
        $maxSeq = 0;
        $latest = static::where('quote_no', 'like', 'SG-BQ-%')
            ->orderByDesc('id')
            ->limit(25)
            ->pluck('quote_no');

        foreach ($latest as $code) {
            if (preg_match('/^SG-BQ-(\d+)$/i', (string) $code, $m)) {
                $maxSeq = max($maxSeq, (int) $m[1]);
            }
        }

        $next = max($maxSeq, (int) static::max('id')) + 1;

        do {
            $candidate = 'SG-BQ-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (static::where('quote_no', $candidate)->exists());

        return $candidate;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function statusStepIndex(): int
    {
        $keys = array_keys(self::STATUSES);
        $index = array_search($this->status, $keys, true);

        return $index === false ? 0 : (int) $index;
    }

    public function isQuotationLocked(): bool
    {
        if (in_array($this->payment_status, ['arranged', 'paid'], true)) {
            return true;
        }

        if (in_array($this->status, [
            'awaiting_confirmation',
            'payment_confirmed',
            'order_processing',
            'ready_for_delivery',
            'delivered',
        ], true)) {
            return true;
        }

        $hasBeenSent = $this->quoted_at !== null
            || $this->status === 'quotation_sent'
            || ($this->relationLoaded('sentQuotations')
                ? $this->sentQuotations->isNotEmpty()
                : $this->sentQuotations()->exists());

        if (!$hasBeenSent) {
            return false;
        }

        if ($this->status === 'under_review' && !empty($this->customer_change_request)) {
            return false;
        }

        return true;
    }

    public function matchesContact(string $contact): bool
    {
        $trimmed = trim($contact);
        if ($trimmed === '') {
            return false;
        }

        if (str_contains($trimmed, '@')) {
            return strcasecmp($trimmed, trim((string) $this->customer_email)) === 0;
        }

        $inputDigits = preg_replace('/\D+/', '', $trimmed);
        $storedDigits = preg_replace('/\D+/', '', (string) $this->customer_phone);

        if ($inputDigits === '' || $storedDigits === '') {
            return false;
        }

        if ($inputDigits === $storedDigits) {
            return true;
        }

        $inputTail = strlen($inputDigits) >= 9 ? substr($inputDigits, -9) : $inputDigits;
        $storedTail = strlen($storedDigits) >= 9 ? substr($storedDigits, -9) : $storedDigits;

        return strlen($inputTail) >= 7 && $inputTail === $storedTail;
    }

    public function recalculateTotals(): void
    {
        $options = $this->quoteOptions()->get();

        if ($options->isEmpty()) {
            $fee = (float) ($this->delivery_fee ?? 0);
            $subtotal = (float) ($this->quoted_subtotal ?? 0);
            $this->update([
                'quoted_subtotal' => round($subtotal, 2),
                'quoted_total' => round($subtotal + $fee, 2),
            ]);
            return;
        }

        $selected = $options->where('is_selected', true);
        if ($selected->isEmpty()) {
            $selected = $options
                ->groupBy(function ($opt) {
                    return $opt->bulk_request_item_id
                        ? 'item_' . $opt->bulk_request_item_id
                        : 'label_' . mb_strtolower(trim((string) $opt->item_label));
                })
                ->map(fn ($group) => $group->first());
        }

        $subtotal = (float) $selected->sum(fn ($opt) => (float) $opt->line_total);
        $fee = (float) ($this->delivery_fee ?? 0);

        $this->update([
            'quoted_subtotal' => round($subtotal, 2),
            'quoted_total' => round($subtotal + $fee, 2),
        ]);
    }
}
