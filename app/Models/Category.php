<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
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
            \Illuminate\Support\Facades\Cache::forget('search_sidebar_categories');
            \Illuminate\Support\Facades\Cache::forget('home_categories_all');
            \Illuminate\Support\Facades\Cache::forget('home_featured_categories');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('all_categories_flat');
            \Illuminate\Support\Facades\Cache::forget('all_categories_menu_with_sub');
            \Illuminate\Support\Facades\Cache::forget('categories_nav_5');
            \Illuminate\Support\Facades\Cache::forget('all_categories_with_sub');
            \Illuminate\Support\Facades\Cache::forget('search_sidebar_categories');
            \Illuminate\Support\Facades\Cache::forget('home_categories_all');
            \Illuminate\Support\Facades\Cache::forget('home_featured_categories');
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function subcategories()
    {
        return $this->hasMany(SubCategory::class, 'category_id')->orderBy('subcategory_name', 'ASC');
    }

    public function getCategoryPhotoAttribute($value)
    {
        static $existsCache = [];

        if (empty($value)) {
            return 'back/assets/images/admin/no_image.jpg';
        }

        if (!array_key_exists($value, $existsCache)) {
            $existsCache[$value] = file_exists(public_path($value));
        }

        return $existsCache[$value] ? $value : 'back/assets/images/admin/no_image.jpg';
    }
}
