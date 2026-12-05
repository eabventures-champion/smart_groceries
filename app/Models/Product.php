<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $casts = [
        'selling_price' => 'float',
        'discount_price' => 'float',
    ];

    public function getSellingPriceAttribute($value)
    {
        return (float)($value ?? 0);
    }

    public function getDiscountPriceAttribute($value)
    {
        return ($value !== null && $value !== '') ? (float)$value : null;
    }

    public function vendor(){
        return $this->belongsTo(User::class, 'vendor_id','id');
    }

    public function category(){
        return $this->belongsTo(Category::class, 'category_id','id');
    }

    public function subcategory(){
        return $this->belongsTo(SubCategory::class, 'subcategory_id','id');
    }

    public function brand(){
        return $this->belongsTo(Brand::class, 'brand_id','id');
    }

    public function attributes(){
        return $this->hasMany(ProductAttribute::class)->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Apply catalog sorting option to a Product query.
     */
    public function scopeApplyCatalogSort($query, ?string $sort)
    {
        switch ($sort) {
            case 'price_asc':
                return $query->orderByRaw('CAST(selling_price AS DECIMAL(10,2)) ASC');
            case 'price_desc':
                return $query->orderByRaw('CAST(selling_price AS DECIMAL(10,2)) DESC');
            case 'discount':
                return $query->orderByRaw('COALESCE(CAST(discount_price AS DECIMAL(10,2)), 0) DESC, id DESC');
            default:
                return $query->orderBy('id', 'DESC');
        }
    }

    public static function get_attribute($product_id, $size){
        $trimmed = trim((string)$size);
        $product_attribute = ProductAttribute::where('product_id', $product_id)
            ->where(function($q) use ($trimmed, $size) {
                $q->where('size', $trimmed)->orWhere('size', $size);
            })->first();

        if (!$product_attribute) {
            $product_attribute = ProductAttribute::where('product_id', $product_id)->first();
        }

        if (!$product_attribute) {
            return array('product_stock' => 0, 'selling_price' => 0, 'final_price' => 0, 'discount' => 0, 'discount_percent' => 0);
        }

        $attrArray = $product_attribute->toArray();
        $product_attribute_stock = $attrArray['stock'];
        $attrPrice = (float)$attrArray['price'];

        $productDetails = Product::select('discount_price', 'category_id')->where('id', $product_id)->first();
        $discount_price = (float)($productDetails->discount_price ?? 0);

        if($discount_price > 0){
            $discount_percent = $discount_price;
            $value = (100 - $discount_price)/100; 
            $final_price = $value * $attrPrice;
            $discount = $attrPrice - $final_price;
        }else{
            $discount_percent = 0;
            $final_price = $attrPrice;
            $discount = 0;
        }

        return array(
            'product_stock' => $product_attribute_stock,
            'selling_price' => $attrPrice,
            'final_price' => $final_price,
            'discount' => $discount,
            'discount_percent' => $discount_percent
        );
    }

    public function getProductThumbnailAttribute($value)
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

    public function totalStock()
    {
        $attributeSum = $this->attributes()->sum('stock');
        if ($attributeSum > 0) {
            return (int)$attributeSum;
        }
        return (int)$this->product_qty;
    }

    public function checkStockAndAlert()
    {
        $totalStock = $this->totalStock();
        
        if ($totalStock <= 10) {
            if (!$this->low_stock_alert_sent) {
                // Send alert
                $this->sendLowStockAlert($totalStock);
                
                // Set flag and save quietly to avoid triggering saved event again
                $this->low_stock_alert_sent = true;
                $this->saveQuietly();
            }
        } else {
            if ($this->low_stock_alert_sent) {
                $this->low_stock_alert_sent = false;
                $this->saveQuietly();
            }
        }
    }

    protected function sendLowStockAlert($totalStock)
    {
        $admins = User::where('role', 'admin')->get();
        
        foreach ($admins as $admin) {
            // Send Database Notification
            $admin->notify(new \App\Notifications\LowStockAlertNotification($this, $totalStock));
            
            // Send Email Alert
            try {
                \Illuminate\Support\Facades\Mail::to($admin->email)->send(new \App\Mail\LowStockAlertMail($this, $totalStock));
            } catch (\Exception $e) {
                // Fail silently in case mail server is not configured in local environment
                \Illuminate\Support\Facades\Log::error("Failed to send low stock email: " . $e->getMessage());
            }
        }
    }

    public static function searchSelectColumns(): array
    {
        return [
            'id',
            'category_id',
            'product_name',
            'product_slug',
            'product_thumbnail',
            'selling_price',
            'discount_price',
        ];
    }

    public static function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    protected static function buildBooleanFulltextQuery(array $tokens): string
    {
        $parts = [];
        foreach ($tokens as $token) {
            $clean = preg_replace('/[+\-><()~*"@]+/', '', $token);
            if ($clean !== '' && mb_strlen($clean) >= 3) {
                $parts[] = '+' . $clean . '*';
            }
        }
        return implode(' ', $parts);
    }

    protected static function applyRelevanceOrder($query, string $term)
    {
        $escaped = static::escapeLike($term);

        return $query->orderByRaw(
            'CASE WHEN product_name = ? THEN 1 WHEN product_name LIKE ? THEN 2 WHEN product_name LIKE ? THEN 3 ELSE 4 END ASC, id DESC',
            [$term, $escaped . '%', '% ' . $escaped . '%']
        );
    }

    public static function buildSearchQuery(string $rawTerm, bool $forceFallback = false)
    {
        $term = trim(preg_replace('/\s+/', ' ', $rawTerm));
        $query = static::query()->where('status', 1)->select(static::searchSelectColumns());

        if ($term === '') {
            return $query->whereRaw('1 = 0');
        }

        $tokens = array_values(array_filter(explode(' ', $term), fn ($t) => $t !== ''));
        $isMysql = in_array(\Illuminate\Support\Facades\DB::getDriverName(), ['mysql', 'mariadb'], true);
        $booleanQuery = $isMysql ? static::buildBooleanFulltextQuery($tokens) : '';

        if (!$forceFallback && $booleanQuery !== '') {
            $query->whereRaw(
                'MATCH(product_name, product_tags, product_code) AGAINST (? IN BOOLEAN MODE)',
                [$booleanQuery]
            );
        } elseif (!$forceFallback && count($tokens) === 1) {
            $escaped = static::escapeLike($tokens[0]);
            $query->where('product_name', 'LIKE', $escaped . '%');
        } else {
            $query->where(function ($outer) use ($tokens) {
                foreach ($tokens as $token) {
                    $escaped = static::escapeLike($token);
                    $outer->where(function ($q) use ($escaped) {
                        $q->where('product_name', 'LIKE', '%' . $escaped . '%')
                          ->orWhere('product_tags', 'LIKE', '%' . $escaped . '%')
                          ->orWhere('product_code', 'LIKE', '%' . $escaped . '%');
                    });
                }
            });
        }

        return static::applyRelevanceOrder($query, $term);
    }

    public static function searchItems(string $rawTerm, int $limit = 6)
    {
        try {
            $results = static::buildSearchQuery($rawTerm, false)
                ->with('category:id,category_name')
                ->limit($limit)
                ->get();
        } catch (\Illuminate\Database\QueryException $e) {
            return static::buildSearchQuery($rawTerm, true)
                ->with('category:id,category_name')
                ->limit($limit)
                ->get();
        }

        if ($results->isEmpty() && trim($rawTerm) !== '') {
            $results = static::buildSearchQuery($rawTerm, true)
                ->with('category:id,category_name')
                ->limit($limit)
                ->get();
        }

        return $results;
    }

    public static function searchItemsPaginated(string $rawTerm, int $perPage = 20)
    {
        try {
            $results = static::buildSearchQuery($rawTerm, false)->paginate($perPage)->withQueryString();
        } catch (\Illuminate\Database\QueryException $e) {
            return static::buildSearchQuery($rawTerm, true)->paginate($perPage)->withQueryString();
        }

        if ($results->total() === 0 && trim($rawTerm) !== '') {
            $results = static::buildSearchQuery($rawTerm, true)->paginate($perPage)->withQueryString();
        }

        return $results;
    }

    public static function searchCacheVersion(): int
    {
        return (int) \Illuminate\Support\Facades\Cache::rememberForever('product_search_cache_version', fn () => 1);
    }

    public static function bumpSearchCache(): void
    {
        \Illuminate\Support\Facades\Cache::forever('product_search_cache_version', static::searchCacheVersion() + 1);
        \Illuminate\Support\Facades\Cache::forget('search_sidebar_categories');
        \Illuminate\Support\Facades\Cache::forget('search_sidebar_new_products');
        \Illuminate\Support\Facades\Cache::forget('home_featured_products');
        \Illuminate\Support\Facades\Cache::forget('home_featured_categories');
        \Illuminate\Support\Facades\Cache::forget('footer_popular_products');
    }

    public static function boot()
    {
        parent::boot();

        static::saved(function ($product) {
            $product->checkStockAndAlert();
            \Illuminate\Support\Facades\Cache::forget('home_new_products');
            \Illuminate\Support\Facades\Cache::forget('home_catwise_products_'.$product->category_id);
            static::bumpSearchCache();
        });

        static::deleted(function ($product) {
            \Illuminate\Support\Facades\Cache::forget('home_new_products');
            \Illuminate\Support\Facades\Cache::forget('home_catwise_products_'.$product->category_id);
            static::bumpSearchCache();
        });
    }
}
