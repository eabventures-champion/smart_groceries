<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkRequestItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'allow_alternative' => 'boolean',
    ];

    public function bulkRequest()
    {
        return $this->belongsTo(BulkRequest::class, 'bulk_request_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function quoteOptions()
    {
        return $this->hasMany(BulkQuoteOption::class, 'bulk_request_item_id', 'id')
            ->orderBy('option_code');
    }
}
