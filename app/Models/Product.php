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
        'is_bulk_eligible' => 'boolean',
        'bulk_units' => 'array',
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

    public static function buildSearchQuery(string $rawTerm, bool $forceFallback = false, bool $applyOrder = true)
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

        return $applyOrder ? static::applyRelevanceOrder($query, $term) : $query;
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

    public static function searchItemsPaginated(string $rawTerm, int $perPage = 20, ?string $sort = 'relevance', ?string $categorySlug = null)
    {
        $useRelevanceOrder = in_array($sort, [null, '', 'relevance'], true);
        $categoryId = !empty($categorySlug)
            ? Category::where('category_slug', $categorySlug)->value('id')
            : null;

        $appends = array_filter([
            'search' => $rawTerm,
            'sort' => !$useRelevanceOrder ? $sort : null,
            'category' => $categorySlug ?: null,
        ], fn ($value) => $value !== null && $value !== '');

        $runQuery = function (bool $forceFallback) use ($rawTerm, $perPage, $useRelevanceOrder, $sort, $categorySlug, $categoryId, $appends) {
            $query = static::buildSearchQuery($rawTerm, $forceFallback, $useRelevanceOrder)
                ->with('category:id,category_name,category_slug');

            if (!empty($categorySlug)) {
                if ($categoryId) {
                    $query->where('category_id', $categoryId);
                } else {
                    $query->whereRaw('1 = 0');
                }
            }

            if (!$useRelevanceOrder) {
                $query->applyCatalogSort($sort);
            }

            return $query->paginate($perPage)->appends($appends);
        };

        try {
            $results = $runQuery(false);
        } catch (\Illuminate\Database\QueryException $e) {
            return $runQuery(true);
        }

        if ($results->total() === 0 && trim($rawTerm) !== '' && empty($categorySlug)) {
            $results = $runQuery(true);
        } elseif ($results->total() === 0 && trim($rawTerm) !== '' && !empty($categorySlug) && $categoryId) {
            // Also check fallback in case fulltext missed a token within the selected category
            $results = $runQuery(true);
        }

        return $results;
    }

    /**
     * Count matching active products per category for the given search query.
     */
    public static function searchMatchingCategoryCounts(string $rawTerm): array
    {
        $runCounts = function (bool $forceFallback) use ($rawTerm) {
            return static::buildSearchQuery($rawTerm, $forceFallback, false)
                ->reorder()
                ->select(['category_id'])
                ->selectRaw('COUNT(*) as match_count')
                ->whereNotNull('category_id')
                ->groupBy('category_id')
                ->pluck('match_count', 'category_id')
                ->map(fn ($count) => (int) $count)
                ->all();
        };

        try {
            $counts = $runCounts(false);
        } catch (\Illuminate\Database\QueryException $e) {
            return $runCounts(true);
        }

        if (empty($counts) && trim($rawTerm) !== '') {
            $counts = $runCounts(true);
        }

        return $counts;
    }

    public static function searchCacheVersion(): int
    {
        return (int) \Illuminate\Support\Facades\Cache::rememberForever('product_search_cache_version', fn () => 1);
    }

    public static function formatQuickViewPayload(self $product): array
    {
        $sellingPrice = (float) $product->selling_price;
        $discountPct = $product->discount_price !== null ? (float) $product->discount_price : 0.0;
        $newPrice = $discountPct > 0 ? ((100 - $discountPct) / 100) * $sellingPrice : $sellingPrice;
        $totalStock = (int) ($product->attributes_sum_stock ?? 0);

        $attributeCollection = $product->relationLoaded('attributes')
            ? $product->getRelation('attributes')
            : $product->attributes()->where('stock', '>', 0)->where('status', 1)->get();

        $attributes = $attributeCollection->map(function ($attr) {
            return [
                'id' => $attr->id,
                'product_id' => $attr->product_id,
                'size' => $attr->size,
                'price' => $attr->price,
                'stock' => $attr->stock,
                'status' => $attr->status,
                'sort_order' => $attr->sort_order,
            ];
        })->values()->all();

        return [
            'new_price' => $newPrice,
            'total_stock' => $totalStock,
            'product' => [
                'id' => $product->id,
                'product_name' => $product->product_name,
                'product_slug' => $product->product_slug,
                'product_code' => $product->product_code,
                'product_thumbnail' => $product->product_thumbnail,
                'product_color' => $product->product_color,
                'selling_price' => $sellingPrice,
                'discount_price' => $product->discount_price,
                'category_id' => $product->category_id,
                'brand_id' => $product->brand_id,
                'vendor_id' => $product->vendor_id,
                'category' => $product->category ? [
                    'id' => $product->category->id,
                    'category_name' => $product->category->category_name,
                ] : null,
                'brand' => $product->brand ? [
                    'id' => $product->brand->id,
                    'brand_name' => $product->brand->brand_name,
                ] : null,
            ],
            'color' => explode(',', (string) $product->product_color),
            'product_attribute' => $attributes,
        ];
    }

    public static function quickViewPayloadForId(int $id): array
    {
        $cacheKey = 'quick_view_v' . static::searchCacheVersion() . '_' . $id;

        return \Illuminate\Support\Facades\Cache::remember($cacheKey, 60, function () use ($id) {
            $product = static::select('id', 'product_name', 'product_slug', 'product_code', 'product_thumbnail', 'product_color', 'selling_price', 'discount_price', 'category_id', 'brand_id', 'vendor_id')
                ->with([
                    'category:id,category_name',
                    'brand:id,brand_name',
                    'attributes' => function ($query) {
                        $query->select('id', 'product_id', 'size', 'price', 'stock', 'status', 'sort_order')
                            ->where('stock', '>', 0)
                            ->where('status', 1);
                    },
                ])
                ->withSum('attributes', 'stock')
                ->findOrFail($id);

            return static::formatQuickViewPayload($product);
        });
    }

    public static function quickViewPayloadsForIds(array $ids): array
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $ids), fn ($id) => $id > 0)));
        if (empty($cleanIds)) {
            return [];
        }
        sort($cleanIds);

        $cacheKey = 'qv_batch_v' . static::searchCacheVersion() . '_' . md5(implode(',', $cleanIds));

        return \Illuminate\Support\Facades\Cache::remember($cacheKey, 60, function () use ($cleanIds) {
            $products = static::select('id', 'product_name', 'product_slug', 'product_code', 'product_thumbnail', 'product_color', 'selling_price', 'discount_price', 'category_id', 'brand_id', 'vendor_id')
                ->whereIn('id', $cleanIds)
                ->with([
                    'category:id,category_name',
                    'brand:id,brand_name',
                    'attributes' => function ($query) {
                        $query->select('id', 'product_id', 'size', 'price', 'stock', 'status', 'sort_order')
                            ->where('stock', '>', 0)
                            ->where('status', 1);
                    },
                ])
                ->withSum('attributes', 'stock')
                ->get();

            $map = [];
            foreach ($products as $product) {
                $map[$product->id] = static::formatQuickViewPayload($product);
            }
            return $map;
        });
    }

    public static function recordSearchTerm(string $rawTerm): void
    {
        $term = trim(preg_replace('/\s+/', ' ', $rawTerm));
        $length = mb_strlen($term);
        if ($length < 2 || $length > 40) {
            return;
        }

        try {
            $terms = \Illuminate\Support\Facades\Cache::get('sg_frequent_search_terms', []);
            if (!is_array($terms)) {
                $terms = [];
            }

            $key = mb_strtolower($term);
            $prevCount = isset($terms[$key]['count']) ? (int) $terms[$key]['count'] : 0;
            $terms[$key] = [
                'label' => $term,
                'count' => $prevCount + 1,
            ];

            uasort($terms, function ($a, $b) {
                return ((int) ($b['count'] ?? 0)) <=> ((int) ($a['count'] ?? 0));
            });

            if (count($terms) > 60) {
                $terms = array_slice($terms, 0, 60, true);
            }

            \Illuminate\Support\Facades\Cache::put('sg_frequent_search_terms', $terms, now()->addDays(30));
        } catch (\Throwable $e) {
            // Never fail search responses due to cache writes
        }
    }

    public static function frequentSearchTerms(int $limit = 6): array
    {
        $result = [];
        $seen = [];

        try {
            $terms = \Illuminate\Support\Facades\Cache::get('sg_frequent_search_terms', []);
            if (is_array($terms) && !empty($terms)) {
                uasort($terms, function ($a, $b) {
                    return ((int) ($b['count'] ?? 0)) <=> ((int) ($a['count'] ?? 0));
                });

                foreach ($terms as $entry) {
                    $label = trim((string) ($entry['label'] ?? ''));
                    if ($label === '') {
                        continue;
                    }
                    $lower = mb_strtolower($label);
                    if (isset($seen[$lower])) {
                        continue;
                    }
                    $seen[$lower] = true;
                    $result[] = $label;
                    if (count($result) >= $limit) {
                        return $result;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fall through to fallback product names
        }

        try {
            $fallbacks = \Illuminate\Support\Facades\Cache::remember('sg_search_modal_fallback_terms', 3600, function () {
                return static::where('status', 1)
                    ->orderByDesc('featured')
                    ->orderByDesc('id')
                    ->limit(10)
                    ->pluck('product_name')
                    ->filter()
                    ->values()
                    ->all();
            });

            foreach ($fallbacks as $name) {
                $label = trim((string) $name);
                if ($label === '') {
                    continue;
                }
                $lower = mb_strtolower($label);
                if (isset($seen[$lower])) {
                    continue;
                }
                $seen[$lower] = true;
                $result[] = $label;
                if (count($result) >= $limit) {
                    break;
                }
            }
        } catch (\Throwable $e) {
            // Return whatever we gathered so far
        }

        return $result;
    }

    public static function searchModalDiscountProducts(int $limit = 8)
    {
        return \Illuminate\Support\Facades\Cache::remember('sg_search_modal_discount_products', 3600, function () use ($limit) {
            return static::where('status', 1)
                ->whereNotNull('discount_price')
                ->where('discount_price', '>', 0)
                ->with('category:id,category_name')
                ->select(static::searchSelectColumns())
                ->orderByDesc('discount_price')
                ->orderByDesc('id')
                ->limit($limit)
                ->get();
        });
    }

    public static function searchModalFeaturedProducts(int $limit = 8)
    {
        return \Illuminate\Support\Facades\Cache::remember('home_featured_products', 3600, function () use ($limit) {
            return static::where(['featured' => 1, 'status' => 1])
                ->with('category:id,category_name')
                ->select(static::searchSelectColumns())
                ->orderByDesc('id')
                ->limit($limit)
                ->get();
        });
    }

    public function bulkUnitsList(): array
    {
        $raw = $this->bulk_units;
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [];
        }

        $clean = [];
        if (is_array($raw)) {
            foreach ($raw as $unit) {
                $trimmed = trim((string) $unit);
                if ($trimmed !== '' && !in_array($trimmed, $clean, true)) {
                    $clean[] = $trimmed;
                }
            }
        }

        if (empty($clean)) {
            $fallback = trim((string) ($this->bulk_default_unit ?: 'Carton'));
            $clean[] = $fallback !== '' ? $fallback : 'Carton';
        }

        return $clean;
    }

    public static function bulkEligibleProducts(int $limit = 40)
    {
        return \Illuminate\Support\Facades\Cache::remember('sg_bulk_eligible_products', 3600, function () use ($limit) {
            $cols = array_merge(static::searchSelectColumns(), ['is_bulk_eligible', 'bulk_default_unit', 'bulk_units']);
            $marked = static::where(['status' => 1, 'is_bulk_eligible' => true])
                ->with('category:id,category_name')
                ->select($cols)
                ->orderByDesc('featured')
                ->orderBy('product_name', 'ASC')
                ->limit($limit)
                ->get();

            if ($marked->isNotEmpty()) {
                return $marked;
            }

            return static::where('status', 1)
                ->with('category:id,category_name')
                ->select($cols)
                ->orderByDesc('featured')
                ->orderByDesc('id')
                ->limit(min($limit, 24))
                ->get();
        });
    }

    public static function bumpSearchCache(): void
    {
        \Illuminate\Support\Facades\Cache::forever('product_search_cache_version', static::searchCacheVersion() + 1);
        \Illuminate\Support\Facades\Cache::forget('search_sidebar_categories');
        \Illuminate\Support\Facades\Cache::forget('search_sidebar_new_products');
        \Illuminate\Support\Facades\Cache::forget('home_featured_products');
        \Illuminate\Support\Facades\Cache::forget('home_featured_categories');
        \Illuminate\Support\Facades\Cache::forget('footer_popular_products');
        \Illuminate\Support\Facades\Cache::forget('sg_search_modal_discount_products');
        \Illuminate\Support\Facades\Cache::forget('sg_search_modal_fallback_terms');
        \Illuminate\Support\Facades\Cache::forget('sg_bulk_eligible_products');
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
