<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkQuoteOption extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
        'internal_unit_cost' => 'decimal:2',
        'is_selected' => 'boolean',
    ];

    public function bulkRequest()
    {
        return $this->belongsTo(BulkRequest::class, 'bulk_request_id', 'id');
    }

    public function requestItem()
    {
        return $this->belongsTo(BulkRequestItem::class, 'bulk_request_item_id', 'id');
    }
}
