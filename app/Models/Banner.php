<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected static function booted()
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('home_mobile_banners');
        });
        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('home_mobile_banners');
        });
    }
}
