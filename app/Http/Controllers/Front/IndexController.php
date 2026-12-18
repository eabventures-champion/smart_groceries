<?php

namespace App\Http\Controllers\Front;

use App\Models\Product;
use App\Models\Category;
use App\Models\MultiImage;
use App\Models\SubCategory;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ProductAttribute;
use App\Http\Controllers\Controller;
use App\Mail\AdminNewUserMail;
// use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Notifications\RegisterUserNotification;
use Illuminate\Support\Facades\Mail;

class IndexController extends Controller
{
    public function index(){
        return view('front.index');
    }

    public function about_us(){
        return view('front.information.about_us');
    }
    public function privacy_policy(){
        return view('front.information.privacy_policy');
    }
    public function terms_conditions(){
        return view('front.information.terms_conditions');
    }

    public function product_details($id, $slug){
        $product = Product::with([
            'category',
            'subcategory',
            'brand',
            'vendor',
            'attributes' => function($query){
                $query->where('stock', '>', 0)->where('status', 1);
            }
        ])->find($id);

        $color = $product->product_color;
        $product_color = explode(',', $color);

        $size = $product->product_size;
        $product_size = explode(',', $size);

        $multiImage = MultiImage::where('product_id', $id)->get();
        if ($product->product_thumbnail) {
            $thumbImg = new MultiImage();
            $thumbImg->photo_name = $product->product_thumbnail;
            $thumbImg->product_id = $id;
            $multiImage->prepend($thumbImg);
        }
        $cat_id = $product->category_id;
        $relatedProduct = Product::with('category')->where('category_id', $cat_id)->where('id', '!=', $id)->orderBy('id', 'DESC')->limit(4)->get();

        $total_stock = ProductAttribute::where('product_id', $id)->sum('stock');

        return view('front.product.product_details', compact('product', 'cat_id', 'product_color', 'product_size', 'multiImage', 'relatedProduct', 'total_stock'));
    }

    public function get_product_price(Request $request){
        if($request->ajax()){
            $data = $request->all();
            // echo "<pre>"; print_r($data); die;

            $get_attribute = Product::get_attribute($data['product_id'], $data['size']);
            return $get_attribute;
        }
    }

    public function cat_wise_product(Request $request, $id, $slug){
        $breadcat = Category::where('id', $id)->firstOrFail();
        $products = Product::where('status', 1)->with('category:id,category_name');

        $filter_category = [];
        if (!empty($request->category)) {
            $filter_category = explode(',', $request->category);
        } else {
            $filter_category[] = $breadcat->category_slug;
        }

        $filter_subcategory = [];
        if (!empty($request->subcategory)) {
            $sub_slugs = explode(',', $request->subcategory);
            $filter_subcategory = $sub_slugs;
            $subcatIds = SubCategory::select('id')->whereIn('subcategory_slug', $sub_slugs)->pluck('id')->toArray();
            $products->whereIn('subcategory_id', $subcatIds);
        } else if (!empty($request->category)) {
            $slugs = explode(',', $request->category);
            $catIds = Category::select('id')->whereIn('category_slug', $slugs)->pluck('id')->toArray();
            $products->whereIn('category_id', $catIds);
        } else {
            $products->where('category_id', $id);
        }

        if (!empty($request->brand)) {
            $slugs = explode(',', $request->brand);
            $brandIds = Brand::select('id')->whereIn('brand_slug', $slugs)->pluck('id')->toArray();
            $products->whereIn('brand_id', $brandIds);
        }

        $sort = (string) $request->input('sort', 'latest');
        $products->applyCatalogSort($sort);

        $products = $products->paginate(20)->withQueryString();
        
        if ($request->ajax() || $request->has('ajax') || $request->wantsJson()) {
            return view('front.product.shop_grid_partial', compact('products', 'sort'))->render();
        }

        $categories = Category::orderBy('category_name', 'ASC')->get();
        $subcategories = SubCategory::where('category_id', $breadcat->id)
            ->withCount(['products' => function ($q) {
                $q->where('status', 1);
            }])
            ->orderBy('subcategory_name', 'ASC')
            ->get();
        $parentProductCount = Product::where('category_id', $breadcat->id)->where('status', 1)->count();
        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $newProduct = Product::where('status', 1)->orderBy('id', 'DESC')->limit(3)->get();

        return view('front.product.category_view', compact('products', 'categories', 'subcategories', 'parentProductCount', 'brands', 'breadcat', 'newProduct', 'filter_category', 'filter_subcategory', 'sort'));
    }

    public function sub_cat_wise_product(Request $request, $id, $slug){
        $breadsubcat = SubCategory::with('category')->where('id', $id)->firstOrFail();
        $products = Product::where('status', 1)->with('category:id,category_name');

        $filter_category = [];
        if (!empty($request->category)) {
            $filter_category = explode(',', $request->category);
        } else {
            $filter_category[] = $breadsubcat->category->category_slug;
        }

        $filter_subcategory = [];
        if (!empty($request->subcategory)) {
            $sub_slugs = explode(',', $request->subcategory);
            $filter_subcategory = $sub_slugs;
            $subcatIds = SubCategory::select('id')->whereIn('subcategory_slug', $sub_slugs)->pluck('id')->toArray();
            $products->whereIn('subcategory_id', $subcatIds);
        } else if (!empty($request->category)) {
            $slugs = explode(',', $request->category);
            $catIds = Category::select('id')->whereIn('category_slug', $slugs)->pluck('id')->toArray();
            $products->whereIn('category_id', $catIds);
        } else {
            $products->where('subcategory_id', $id);
        }

        if (!empty($request->brand)) {
            $slugs = explode(',', $request->brand);
            $brandIds = Brand::select('id')->whereIn('brand_slug', $slugs)->pluck('id')->toArray();
            $products->whereIn('brand_id', $brandIds);
        }

        $sort = (string) $request->input('sort', 'latest');
        $products->applyCatalogSort($sort);

        $products = $products->paginate(20)->withQueryString();

        if ($request->ajax() || $request->has('ajax') || $request->wantsJson()) {
            return view('front.product.shop_grid_partial', compact('products', 'sort'))->render();
        }

        $categories = Category::orderBy('category_name','ASC')->get();
        $parentCat = $breadsubcat->category;
        $subcategories = SubCategory::where('category_id', $parentCat->id)
            ->withCount(['products' => function ($q) {
                $q->where('status', 1);
            }])
            ->orderBy('subcategory_name', 'ASC')
            ->get();
        $parentProductCount = Product::where('category_id', $parentCat->id)->where('status', 1)->count();
        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $newProduct = Product::where('status', 1)->orderBy('id','DESC')->limit(3)->get();

        return view('front.product.subcategory_view', compact('products', 'categories', 'subcategories', 'parentProductCount', 'brands', 'breadsubcat', 'newProduct', 'filter_category', 'filter_subcategory', 'sort'));
    }

    public function product_view_ajax($id){
        return response()->json(Product::quickViewPayloadForId((int) $id));
    }

    public function product_search(Request $request){
        $request->validate(['search' => 'required|string|max:120']);

        $item = trim(preg_replace('/\s+/', ' ', (string) $request->input('search')));
        if ($item === '') {
            return redirect()->back();
        }

        Product::recordSearchTerm($item);

        $categories = \Illuminate\Support\Facades\Cache::remember('search_sidebar_categories', 3600, function () {
            return Category::select('id', 'category_name', 'category_slug', 'category_photo')
                ->withCount(['products' => function ($query) {
                    $query->where('status', 1);
                }])
                ->orderBy('category_name', 'ASC')
                ->get();
        });

        $allowedSorts = ['relevance', 'latest', 'price_asc', 'price_desc', 'discount'];
        $sort = (string) $request->input('sort', 'relevance');
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'relevance';
        }
        $selectedCategory = trim((string) $request->input('category', ''));

        $products = Product::searchItemsPaginated($item, 20, $sort, $selectedCategory !== '' ? $selectedCategory : null);
        $matchingCategoryCounts = Product::searchMatchingCategoryCounts($item);

        $newProduct = \Illuminate\Support\Facades\Cache::remember('search_sidebar_new_products', 3600, function () {
            return Product::where('status', 1)
                ->select(Product::searchSelectColumns())
                ->orderBy('id', 'DESC')
                ->limit(3)
                ->get();
        });

        return view('front.product.search', compact(
            'products',
            'item',
            'categories',
            'newProduct',
            'sort',
            'selectedCategory',
            'matchingCategoryCounts'
        ));
    }

    public function search_product(Request $request){
        $request->validate(['search' => 'required|string|max:120']);

        $item = trim(preg_replace('/\s+/', ' ', (string) $request->input('search')));
        if ($item === '') {
            $products = collect();
            return view('front.product.search_product', compact('products', 'item'));
        }

        $cacheKey = 'product_search_live_v' . Product::searchCacheVersion() . '_' . md5(mb_strtolower($item));
        $products = \Illuminate\Support\Facades\Cache::remember($cacheKey, 60, function () use ($item) {
            return Product::searchItems($item, 6);
        });

        return view('front.product.search_product', compact('products', 'item'));
    }

    public function confirm_user_account(Request $request, $user, $hash){
        $user_details = User::findOrFail($user);

        if (!hash_equals(sha1($user_details->email), (string) $hash)) {
            abort(403, 'Invalid confirmation link.');
        }

        if ($user_details->status === 'active') {
            $notification = array(
                'message' => 'Your account is already activated. You can login',
                'alert-type' => 'info'
            );

            return redirect()->route('login')->with($notification);
        }

        $user_details->status = 'active';
        $user_details->email_verified_at = now();

        if (empty($user_details->referral_code)) {
            $user_details->referral_code = User::generateReferralCode($user_details->username ?? $user_details->name);
        }

        if (empty($user_details->student_id)) {
            if ($user_details->status_identity === 'student' && $user_details->year_of_admission && $user_details->year_of_completion) {
                $user_details->student_id = User::generateStudentId($user_details->year_of_admission, $user_details->year_of_completion);
            } elseif ($user_details->status_identity === 'non-student') {
                $year = $user_details->created_at ? (int) $user_details->created_at->format('Y') : (int) date('Y');
                $user_details->student_id = User::generateNonStudentId($year);
            }
        }

        $user_details->save();

        // Send Welcome email
        $email = $user_details->email;
        $messageData = [
            'email' => $email,
            'name' => $user_details->name,
        ];

        Mail::send('emails.user_confirmed', $messageData, function($message) use ($email){
            $message->to($email)->subject('Welcome!, Your account is activated');
        });

        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new RegisterUserNotification($request, $user_details));
        }

        $adminRecipients = User::where('role', 'admin')
            ->where('status', 'active')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get()
            ->unique(fn (User $admin) => strtolower(trim((string) $admin->email)));

        $referrer = $user_details->referrer;
        foreach ($adminRecipients as $adminRecipient) {
            try {
                Mail::to($adminRecipient->email)->send(new AdminNewUserMail($user_details, $referrer));
            } catch (\Throwable $e) {
                Log::error('Failed to send admin new user registration email: ' . $e->getMessage(), [
                    'registered_user_id' => $user_details->id,
                    'admin_email' => $adminRecipient->email,
                ]);
            }
        }

        $notification = array(
            'message' => 'Your account is now activated, you can login now',
            'alert-type' => 'info'
        );

        return redirect()->route('login')->with($notification);
    }
}
