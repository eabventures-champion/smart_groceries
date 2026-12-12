<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkSentQuotation extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'options_snapshot' => 'array',
        'email_sent' => 'boolean',
        'sent_at' => 'datetime',
        'quoted_subtotal' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'quoted_total' => 'decimal:2',
    ];

    public function bulkRequest()
    {
        return $this->belongsTo(BulkRequest::class, 'bulk_request_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function sentByAdmin()
    {
        return $this->belongsTo(User::class, 'sent_by_admin_id', 'id');
    }
}
