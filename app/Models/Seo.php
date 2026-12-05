<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seo extends Model
{
    use HasFactory;
    protected $guarded = [];

    public static function cached()
    {
        return \Illuminate\Support\Facades\Cache::remember('seo_setting_1', 86400, function () {
            return self::find(1);
        });
    }

    protected static function booted()
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('seo_setting_1');
        });
        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('seo_setting_1');
        });
    }
}
