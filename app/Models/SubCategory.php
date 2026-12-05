<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    use HasFactory;
    protected $guarded= [];

    protected static function booted()
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('all_categories_flat');
            \Illuminate\Support\Facades\Cache::forget('all_categories_menu_with_sub');
            \Illuminate\Support\Facades\Cache::forget('categories_nav_5');
            \Illuminate\Support\Facades\Cache::forget('all_categories_with_sub');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('all_categories_flat');
            \Illuminate\Support\Facades\Cache::forget('all_categories_menu_with_sub');
            \Illuminate\Support\Facades\Cache::forget('categories_nav_5');
            \Illuminate\Support\Facades\Cache::forget('all_categories_with_sub');
        });
    }

    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function products(){
        return $this->hasMany(Product::class, 'subcategory_id', 'id');
    }
}
