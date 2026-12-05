<?php

namespace App\Http\Controllers\Front;

use Carbon\Carbon;
use App\Models\WishList;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart;

class WishListController extends Controller
{
    public function add_to_wish_list(Request $request, $product_id){

        if (Auth::check()) {
            $exists = WishList::where('user_id', Auth::id())->where('product_id', $product_id)->first();

            if (!$exists) {
               WishList::insert([
                'user_id' => Auth::id(),
                'product_id' => $product_id,
                'created_at' => Carbon::now(),

               ]);
               return $this->wishlistResponse('Successfully added to your WishList');
            } else{
                return response()->json(['error' => 'This product is already in your WishList' ]);
            } 

        }else{
            return response()->json(['error' => 'Kindly login your account' ]);
        }
    }

    public function all_wish_list(){
        return view('front.wishlist.view_wishlist');
    }

    public function get_wish_list_product(){
        $wishlist = WishList::with('product')->where('user_id', Auth::id())->latest()->get();
        $wishQty = $wishlist->count(); 
        // echo "<pre>"; print_r($wishlist); die;

        return response()->json(['wishlist'=> $wishlist, 'wishQty' => $wishQty]);
    }

    public function wish_list_remove($id){
        WishList::where('user_id', Auth::id())->where('id', $id)->delete();

        return $this->wishlistResponse('Product Successfully Removed');
    }

    public function wish_list_bulk_delete(Request $request){
        $ids = $request->ids;
        if (is_array($ids) && count($ids) > 0) {
            WishList::where('user_id', Auth::id())->whereIn('id', $ids)->delete();
            return $this->wishlistResponse('Selected Products Successfully Removed');
        }
        return response()->json(['error' => 'Please select products to remove']);
    }

    public function wish_list_move_all_to_cart(Request $request){
        $query = WishList::with(['product.attributes'])->where('user_id', Auth::id());
        if (is_array($request->ids) && count($request->ids) > 0) {
            $query->whereIn('id', $request->ids);
        }
        $items = $query->get();

        if ($items->isEmpty()) {
            return response()->json(['error' => 'Your wishlist is empty.']);
        }

        $addedCount = 0;
        $alreadyInCartCount = 0;
        $skippedOutOfStock = 0;
        $movedWishlistIds = [];

        foreach ($items as $wishItem) {
            $product = $wishItem->product;
            if (!$product || (int) $product->status !== 1) {
                $skippedOutOfStock++;
                continue;
            }

            $activeAttrs = $product->attributes ? $product->attributes->where('status', 1) : collect();
            $chosenAttr = $activeAttrs->first(function ($attr) {
                return (int) $attr->stock > 0;
            });

            if ($activeAttrs->isNotEmpty() && !$chosenAttr) {
                $skippedOutOfStock++;
                continue;
            }

            $size = $chosenAttr ? trim((string) $chosenAttr->size) : '';
            $basePrice = $chosenAttr ? (float) $chosenAttr->price : (float) ($product->selling_price ?? 0);

            $colors = array_values(array_filter(array_map('trim', explode(',', (string) $product->product_color)), function ($c) {
                return $c !== '' && strtolower($c) !== 'none';
            }));
            $color = count($colors) > 0 ? $colors[0] : '';

            $discount = (float) ($product->discount_price ?? 0);
            $finalPrice = $discount > 0 ? ((100 - $discount) / 100) * $basePrice : $basePrice;

            $alreadyExists = Cart::search(function ($cartItem) use ($product, $size, $color) {
                return (int) $cartItem->id === (int) $product->id
                    && trim((string) ($cartItem->options->size ?? '')) === $size
                    && trim((string) ($cartItem->options->color ?? '')) === $color;
            })->isNotEmpty();

            if ($alreadyExists) {
                $alreadyInCartCount++;
                $movedWishlistIds[] = $wishItem->id;
                continue;
            }

            Cart::add([
                'id' => $product->id,
                'name' => $product->product_name,
                'qty' => 1,
                'price' => $finalPrice,
                'weight' => 1,
                'options' => [
                    'image' => $product->product_thumbnail,
                    'color' => $color,
                    'size' => $size,
                    'vendor' => $product->vendor_id,
                ],
            ]);

            $addedCount++;
            $movedWishlistIds[] = $wishItem->id;
        }

        if (!empty($movedWishlistIds)) {
            WishList::where('user_id', Auth::id())->whereIn('id', $movedWishlistIds)->delete();
        }

        if ($addedCount > 0 && Session::has('coupon')) {
            Session::forget('coupon');
        }

        if ($addedCount === 0 && $alreadyInCartCount === 0) {
            return response()->json(['error' => 'None of the wishlist items are currently in stock.']);
        }

        $message = $addedCount > 0
            ? ($addedCount . ' ' . ($addedCount === 1 ? 'item' : 'items') . ' moved to your cart!')
            : 'All wishlist items are already in your cart!';

        if ($skippedOutOfStock > 0) {
            $message .= ' (' . $skippedOutOfStock . ' out-of-stock skipped)';
        }

        $remainingWishlist = WishList::with('product')->where('user_id', Auth::id())->latest()->get();

        return response()->json([
            'success' => $message,
            'addedCount' => $addedCount,
            'skippedCount' => $skippedOutOfStock,
            'redirect' => route('mycart'),
            'carts' => Cart::content(),
            'cartItems' => Cart::content()->count(),
            'cartQty' => Cart::count(),
            'cartTotal' => Cart::total(),
            'wishlist' => $remainingWishlist,
            'wishQty' => $remainingWishlist->count(),
        ]);
    }

    private function wishlistResponse($successMessage) {
        $wishlist = WishList::with('product')->where('user_id', Auth::id())->latest()->get();
        $wishQty = $wishlist->count(); 
        return response()->json([
            'success' => $successMessage,
            'wishlist' => $wishlist,
            'wishQty' => $wishQty
        ]);
    }
}
