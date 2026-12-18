<?php

use App\Http\Controllers\Back\AdminTwoFactorSettingController;
use App\Http\Controllers\Back\DeliveryAreaController;
use App\Http\Controllers\Back\RecognitionTierController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\RedirectIfAuthenticated;



// Route::get('/', function () {
//     return view('welcome');
// });

Route::namespace('App\Http\Controllers\Front')->group(function(){

    Route::controller(IndexController::class)->group(function(){

        Route::get('/', 'index');
        Route::get('product/details/{id}/{slug}', 'product_details');
        Route::post('get-product-price', 'get_product_price');
        Route::get('product/category/{id}/{slug}', 'cat_wise_product');
        Route::get('product/subcategory/{id}/{slug}', 'sub_cat_wise_product');
        Route::get('product/view/modal/{id}', 'product_view_ajax');
        Route::match(['get', 'post'], 'search', 'product_search')->name('product.search');
        Route::post('search-product', 'search_product');

        Route::get('about-us', 'about_us')->name('about_us');
        Route::get('privacy-policy', 'privacy_policy')->name('privacy_policy');
        Route::get('terms-conditions', 'terms_conditions')->name('terms_conditions');



        Route::get('user/confirm/{user}/{hash}', 'confirm_user_account')
            ->middleware(['signed', 'throttle:6,1'])
            ->name('user.confirm');
    });

    Route::controller(ShopController::class)->group(function(){
        Route::get('shop', 'shop_page')->name('shop.page');
        Route::post('shop/filter', 'shop_filter')->name('shop.filter');
    });

    // Route::get('/', 'IndexController@index');
    // Route::get('product/details/{id}/{slug}', 'IndexController@product_details');
    // Route::get('product/category/{id}/{slug}', 'IndexController@cat_wise_product');
    // Route::get('product/subcategory/{id}/{slug}', 'IndexController@sub_cat_wise_product');
    // Route::get('product/view/modal/{id}', 'IndexController@product_view_ajax');
    // Route::post('/search' , 'product_search')->name('product.search');

    // Route::post('cart/data/store/{id}', 'CartController@add_to_cart');
    // Route::get('product/mini/cart', 'CartController@add_mini_cart');
    // Route::get('minicart/product/remove/{rowId}', 'CartController@remove_mini_cart');
    // Route::post('details-cart/data/store/{id}', 'CartController@add_to_cart_details');

    // Route::post('coupon-apply', 'CartController@coupon_apply');
    // Route::get('coupon-calculation', 'CartController@coupon_calculation');
    // Route::get('coupon-remove', 'CartController@coupon_remove');
    // Route::get('checkout', 'CartController@checkout_create')->name('checkout');

    Route::controller(CartController::class)->group(function(){

        Route::post('coupon-apply', 'coupon_apply')->middleware('throttle:10,1');
        Route::get('coupon-calculation', 'coupon_calculation');
        Route::get('coupon-remove', 'coupon_remove');
        Route::get('checkout', 'checkout_create')->name('checkout');

        Route::post('cart/data/store/{id}', 'add_to_cart');
        Route::get('product/mini/cart', 'add_mini_cart');
        Route::get('minicart/product/remove/{rowId}', 'remove_mini_cart');
        Route::post('details-cart/data/store/{id}', 'add_to_cart_details');

        Route::get('mycart', 'my_cart')->name('mycart');
        Route::get('get-cart-product', 'get_cart_product');
        Route::get('cart-remove/{rowId}', 'cart_remove');
        Route::get('cart-decrement/{rowId}', 'cart_decrement');
        Route::get('cart-increment/{rowId}', 'cart_increment');
        Route::get('cart-empty', 'cart_empty')->name('cart.empty');
        Route::post('cart-update-properties', 'update_cart_item_properties');
    });

    Route::post('add-to-wishlist/{product_id}', 'WishListController@add_to_wish_list');
    // Route::post('add-to-compare/{product_id}', 'CompareController@add_to_compare');

    // Route::get('login', 'UserController@login')->name('login');
    // Route::get('register', 'UserController@register')->name('register');
    // Route::post('user/register', 'UserController@user_register');
    // Route::post('user/login', 'UserController@user_login');

    // Route::get('user/confirm/{code}', 'UserController@confirm_user_account');

    // Route::group(['middleware'=>['auth']], function(){
    //     Route::get('dashboard', 'UserController@dashboard')->name('dashboard');
    //     Route::post('profile/update', 'UserController@user_profile_update')->name('user.profile.update');
    //     Route::post('password/update', 'UserController@user_password_update')->name('user.password.update');
    //     Route::get('logout', 'UserController@user_logout')->name('user.logout');
    // });

    // Route::match(['get', 'post'],'user-forgot-password', 'UserController@forgot_password')->name('forgot_password');

    // Route::get('page-contact', 'UserController@page_contact')->name('page_contact');

        Route::get('chat-analytics/update', [App\Http\Controllers\Front\UserController::class, 'update_chat_analytics']);
        Route::get('location-get/ajax/{institution_id}', [App\Http\Controllers\Front\CheckOutController::class, 'location_get_ajax']);
        Route::get('location-by-name/ajax/{district_name}', [App\Http\Controllers\Front\CheckOutController::class, 'location_by_name_ajax']);
        Route::get('institution-get/ajax/{region_id}', [App\Http\Controllers\Front\CheckOutController::class, 'institution_get_ajax']);
        Route::get('hall-get/ajax/{institution_id}', [App\Http\Controllers\Front\CheckOutController::class, 'hall_get_ajax']);
        Route::get('hall-by-name/ajax/{district_name}', [App\Http\Controllers\Front\CheckOutController::class, 'hall_by_name_ajax']);

        // Paystack callback and webhook (must remain reachable even if browser session cookie is lost across redirect)
        Route::get('payment/callback', [App\Http\Controllers\Front\StripeController::class, 'handleGatewayCallback'])->name('payment.callback');
        Route::post('payment/webhook', [App\Http\Controllers\Front\StripeController::class, 'handlePaystackWebhook'])->name('payment.webhook');

    // SG Bulk Purchase (Public Hub, Guest Request & Quote Tracking + Auth Checkout Gate)
    Route::controller(\App\Http\Controllers\Front\BulkOrderController::class)->group(function () {
        Route::get('bulk-order', 'index')->name('bulk.order.index');
        Route::post('bulk-order/request', 'store')->middleware('throttle:15,1')->name('bulk.order.store');
        Route::get('bulk-order/track', 'trackForm')->name('bulk.order.track');
        Route::post('bulk-order/track', 'trackLookup')->middleware('throttle:20,1')->name('bulk.order.track.lookup');
        Route::get('bulk-order/quote/{quote_no}', 'showQuote')->name('bulk.order.quote.show');
        Route::post('bulk-order/quote/{quote_no}/request-changes', 'requestChanges')->middleware('throttle:15,1')->name('bulk.order.quote.changes');
        Route::get('bulk-order/payment/callback', 'handlePaymentCallback')->name('bulk.order.payment.callback');

        Route::middleware(['auth'])->group(function () {
            Route::post('bulk-order/quote/{quote_no}/accept', 'acceptQuote')->name('bulk.order.quote.accept');
            Route::post('bulk-order/quote/{quote_no}/confirm-delivery', 'confirmDelivery')->name('bulk.order.quote.confirm_delivery');
        });
    });

    // User All Route
    Route::middleware(['auth','role:user'])->group(function() {

        Route::controller(WishListController::class)->group(function(){
            Route::get('wishlist', 'all_wish_list')->name('wishlist');
            Route::get('get-wishlist-product', 'get_wish_list_product');
            Route::get('wishlist-remove/{id}', 'wish_list_remove');
            Route::post('wishlist-bulk-delete', 'wish_list_bulk_delete');
            Route::post('wishlist-move-all-to-cart', 'wish_list_move_all_to_cart')->name('wishlist.move_all_to_cart');
        });

        // Route::controller(CompareController::class)->group(function(){
        //     Route::get('compare', 'all_compare')->name('compare');
        //     Route::get('get-compare-product', 'get_compare_product');
        //     Route::get('compare-remove/{id}', 'compare_remove');
        // });

        Route::controller(CheckOutController::class)->group(function(){
            Route::post('checkout/store' , 'check_out_store')->name('checkout.store');
        });

        // Stripe All Route
        Route::controller(StripeController::class)->group(function(){
            Route::post('stripe/order', 'stripe_order')->name('stripe.order');
            // Route::post('cash/order', 'cash_order')->name('cash.order');
            Route::post('store/order', 'store_order')->name('store.order');
        });

        // User Dashboard All Route
        Route::controller(UserController::class)->group(function(){

            Route::get('dashboard', 'dashboard')->name('dashboard');
            Route::post('profile/update', 'user_profile_update')->name('user.profile.update');
            Route::post('password/update', 'user_password_update')->name('user.password.update');
            Route::get('logout', 'user_logout')->name('user.logout');

            Route::get('user/order/page' , 'user_order_page')->name('user.order.page');
            Route::get('user/bookings', 'user_bookings')->name('user.bookings');
            Route::get('return/order/page' , 'return_order_page')->name('return.order.page');
            Route::get('user/track/order' , 'user_track_order')->name('user.track.order');
            Route::get('user/account/page' , 'user_account')->name('user.account.page');
            Route::get('user/change/password' , 'user_change_password')->name('user.change.password');

            Route::get('user/order_details/{order_id}' , 'user_order_details');
            Route::get('user/invoice_download/{order_id}' , 'user_order_invoice');
            Route::post('return/order/{order_id}' , 'return_order')->name('return.order');
            Route::post('user/order/confirm-delivery/{order_id}', 'confirm_order_delivery')->name('user.confirm.delivery');
            Route::post('user/order/testimonial/{order_id}', 'store_order_testimonial')->middleware('throttle:10,1')->name('user.order.testimonial.store');
            Route::post('user/mark-notification-as-read/{id}', 'markNotificationAsRead')->name('user.mark.notification.read');

            Route::post('order/tracking' , 'order_tracking')->middleware('throttle:10,1')->name('order.tracking');
            Route::get('check-phone-unique', 'check_phone_unique');
            Route::post('user/setup-residence', 'setup_residence')->name('user.setup_residence');
        });

        Route::controller(ReviewController::class)->group(function(){
            Route::post('store/review', 'store_review')->middleware('throttle:10,1')->name('store.review');
        });

        Route::controller(ComplaintController::class)->group(function(){
            Route::get('user/complaints', 'user_complaints')->name('user.complaints');
            Route::post('user/complaint/store', 'store_complaint')->name('user.complaint.store');
        });

        Route::get('user/bulk-orders', [\App\Http\Controllers\Front\BulkOrderController::class, 'userBulkOrders'])->name('user.bulk.orders');

    }); // end group middleware

    Route::controller(FloatingFeatureController::class)->group(function() {
        Route::get('floating-panel/blogs', 'getBlogPosts');
        Route::get('floating-panel/expert-data', 'getExpertsData');
        Route::post('floating-panel/book-expert', 'bookExpert');
        Route::post('floating-panel/request-item', 'submitItemRequest');
        Route::get('floating-panel/item-requests', 'getItemRequests');
        Route::get('floating-panel/track-bookings', 'trackBookings');
        Route::get('floating-panel/affiliate-stats', 'getAffiliateStats');
        Route::post('floating-panel/affiliate-payout', 'requestAffiliatePayout');
    });

});

Route::prefix('/admin')->namespace('App\Http\Controllers\Back')->group(function(){
    Route::get('smart/login', 'AdminAuthController@showLogin')->middleware(RedirectIfAuthenticated::class)->name('admin.login');
    Route::post('smart/login', 'AdminAuthController@authenticate')->middleware([RedirectIfAuthenticated::class, 'throttle:10,1'])->name('admin.login.submit');

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('smart/verify-2fa', 'AdminAuthController@showTwoFactor')->name('admin.2fa.show');
        Route::post('smart/verify-2fa', 'AdminAuthController@verifyTwoFactor')->middleware('throttle:10,1')->name('admin.2fa.verify');
        Route::post('smart/verify-2fa/resend', 'AdminAuthController@resendTwoFactor')->middleware('throttle:3,1')->name('admin.2fa.resend');
        Route::get('logout', 'AdminController@logout')->name('admin.logout');
    });

    Route::middleware(['auth', 'role:admin', 'admin.security'])->group(function () {

        Route::controller(AdminController::class)->group(function(){
            Route::get('dashboard', 'dashboard')->name('admin.dashboard');
            Route::get('profile', 'admin_profile')->name('admin.profile');
            Route::post('profile/update', 'admin_profile_update')->name('admin.profile.update');
            Route::get('change/password', 'admin_change_password')->name('admin.change.password');
            Route::post('update/password', 'admin_update_password')->name('admin.update.password');

            Route::post('mark-notification-as-read/{id}', 'mark_as_read');
            Route::post('mark-all-notification-as-read', 'mark_all_as_read');
            Route::get('delete/all/notifications', 'delete_all_notifications')->name('admin.delete.notifications');

            Route::get('all/users', 'all_admin')->name('all.admin');
            Route::get('add/user', 'add_admin')->name('add.admin');
            Route::post('store/user', 'admin_user_store')->name('admin.user.store');
            Route::get('edit/user/{id}', 'edit_admin_role')->name('edit.admin.role');
            Route::post('update/user/{id}', 'admin_user_update')->name('admin.user.update');
            Route::post('delete/user/{id}', 'delete_admin_role')->name('delete.admin.role');

            Route::get('sales/year-records/{year}', 'getYearSalesRecords')->name('admin.sales.year.records');
            Route::get('orders/delivered-summary', 'getDeliveredOrdersSummary')->name('admin.orders.delivered.summary');
        });

        Route::controller(BrandController::class)->group(function () {
            Route::get('all-brands', 'all_brands')->name('all.brands');
            Route::get('add-brand', 'add_brand')->name('add.brand');
            Route::post('store-brand', 'store_brand')->name('store.brand');
            Route::get('edit-brand/{id}', 'edit_brand')->name('edit.brand');
            Route::post('/update/brand', 'update_brand')->name('update.brand');
            Route::post('delete-brand/{id}', 'delete_brand')->name('delete.brand');
        });

        Route::controller(CategoryController::class)->group(function () {
            Route::get('all-category', 'all_categories')->name('all.categories');
            Route::get('add-category', 'add_category')->name('add.category');
            Route::post('store-category', 'store_category')->name('store.category');
            Route::get('edit-category/{id}', 'edit_category')->name('edit.category');
            Route::post('update-category', 'update_category')->name('update.category');
            Route::post('delete-category/{id}', 'delete_category')->name('delete.category');
        });

        Route::controller(SubCategoryController::class)->group(function () {
            Route::get('all-subcategory', 'all_subcategories')->name('all.subcategories');
            Route::get('add-subcategory', 'add_subcategory')->name('add.subcategory');
            Route::post('store-subcategory', 'store_subcategory')->name('store.subcategory');
            Route::get('edit-subcategory/{id}', 'edit_subcategory')->name('edit.subcategory');
            Route::post('update-subcategory', 'update_subcategory')->name('update.subcategory');
            Route::post('delete-subcategory/{id}', 'delete_subcategory')->name('delete.subcategory');
            Route::get('subcategory/ajax/{category_id}', 'get_sub_category');
        });

        Route::controller(ProductController::class)->group(function(){
            Route::get('all-products', 'all_products')->name('all.products');
            Route::get('add-product', 'add_product')->name('add.product');
            Route::post('store-product', 'store_product')->name('store.product');
            Route::get('edit-product/{id}', 'edit_product')->name('edit.product');
            Route::post('update-product', 'update_product')->name('update.product');
            Route::post('/update-product/thumbnail', 'update_product_thumbnail')->name('update.product.thumbnail');
            Route::post('update-product/multi-image', 'update_multi_image')->name('update.product.multi_image');
            Route::post('delete-product/multi-img/{id}', 'delete_multi_image')->name('delete.multi_image');
            Route::post('store-product/new-multi-image', 'store_new_multi_image')->name('store.new.multi_image');
            Route::get('product-inactive/{id}', 'product_inactive')->name('product.inactive');
            Route::get('product-active/{id}', 'product_active')->name('product.active');
            Route::get('clear-product-variant/{id}', 'clear_product_variant')->name('clear.product.variant');
            Route::post('delete-product/{id}', 'delete_product')->name('delete.product');

            // For Product Attributes
            Route::match(['get','post'], 'add-edit-attributes/{id}', 'add_edit_attributes')->name('add.product.attribute');
            Route::get('product-attribute-inactive/{id}', 'product_attribute_inactive')->name('product.attribute.inactive');
            Route::get('product-attribute-active/{id}', 'product_attribute_active')->name('product.attribute.active');
            Route::post('delete-product-attribute/{id}', 'delete_product_attribute')->name('delete.product.attribute');
            Route::post('edit-attribute/{id}', 'edit_attritube');
            Route::post('update-single-attribute/{id}', 'update_single_attribute')->name('update.single.attribute');
            Route::post('update-attributes-order', 'update_attributes_order')->name('update.attributes.order');
            // Route::post('update-attribute-status', 'update_attribute_status');

            // For Product Stock
            Route::get('product/stock', 'product_stock')->name('product.stock');

            // For Product Image Download
            Route::get('download-product-image/{id}', 'download_product_image')->name('download.product.image');
            Route::get('download-all-product-images', 'download_all_product_images')->name('download.all.product.images');

            // For Product Image Bulk Upload
            Route::get('bulk-upload-images', 'bulk_upload_images')->name('bulk.upload.images');
            Route::post('store-bulk-upload-images', 'store_bulk_upload_images')->name('store.bulk.upload.images');
        });

        Route::controller(SliderController::class)->group(function () {
            Route::get('all-slider', 'all_slider')->name('all.slider');
            Route::get('add-slider', 'add_slider')->name('add.slider');
            Route::post('store-slider', 'store_slider')->name('store.slider');
            Route::get('edit-slider/{id}', 'edit_slider')->name('edit.slider');
            Route::post('update-slider', 'update_slider')->name('update.slider');
            Route::post('delete-slider/{id}', 'delete_slider')->name('delete.slider');
        });

        Route::controller(BannerController::class)->group(function(){
            Route::get('all-banner', 'all_banner')->name('all.banner');
            Route::get('add-banner', 'add_banner')->name('add.banner');
            Route::post('store-banner', 'store_banner')->name('store.banner');
            Route::get('edit-banner/{id}', 'edit_banner')->name('edit.banner');
            Route::post('update-banner', 'update_banner')->name('update.banner');
            Route::post('delete-banner/{id}', 'delete_banner')->name('delete.banner');
        });

        Route::controller(CouponController::class)->group(function(){
            Route::get('all-coupon', 'all_coupon')->name('all.coupon');
            Route::get('add-coupon', 'add_coupon')->name('add.coupon');
            Route::post('store-coupon', 'store_coupon')->name('store.coupon');
            Route::get('edit-coupon/{id}', 'edit_coupon')->name('edit.coupon');
            Route::post('update-coupon', 'update_coupon')->name('update.coupon');
            Route::post('delete-coupon/{id}', 'delete_coupon')->name('delete.coupon');
        });

        Route::controller(DeliveryAreaController::class)->group(function(){
            Route::get('regions', 'all_region')->name('all.regions');
            Route::get('add-region', 'add_region')->name('add.region');
            Route::post('store-region', 'store_region')->name('store.region');
            Route::get('edit-region/{id}', 'edit_region')->name('edit.region');
            Route::post('update-region', 'update_region')->name('update.region');
            Route::post('delete-region/{id}', 'delete_region')->name('delete.region');
        });

        Route::controller(DeliveryAreaController::class)->group(function(){
            Route::get('institutions', 'all_institutions')->name('all.institutions');
            Route::get('add-institution', 'add_institution')->name('add.institution');
            Route::post('store-institution', 'store_institution')->name('store.institution');
            Route::get('edit-institution/{id}', 'edit_institution')->name('edit.institution');
            Route::post('update-institution', 'update_institution')->name('update.institution');
            Route::post('delete-institution/{id}', 'delete_institution')->name('delete.institution');
        });

        Route::controller(DeliveryAreaController::class)->group(function(){
            Route::get('halls', 'all_halls')->name('all.halls');
            Route::get('add-hall', 'add_hall')->name('add.hall');
            Route::post('store-hall', 'store_hall')->name('store.hall');
            Route::get('edit-hall/{id}', 'edit_hall')->name('edit.hall');
            Route::post('update-hall', 'update_hall')->name('update.hall');
            Route::post('delete-hall/{id}', 'delete_hall')->name('delete.hall');
            Route::get('institution/ajax/{region_id}', 'get_institution');
        });

        Route::controller(DeliveryAreaController::class)->group(function(){
            Route::get('locations', 'all_locations')->name('all.locations');
            Route::get('add-location', 'add_location')->name('add.location');
            Route::post('store-location', 'store_location')->name('store.location');
            Route::get('edit-location/{id}', 'edit_location')->name('edit.location');
            Route::post('update-location', 'update_location')->name('update.location');
            Route::post('delete-location/{id}', 'delete_location')->name('delete.location');
        });

        Route::controller(OrderController::class)->group(function(){
            Route::get('pending/order' , 'pending_order')->name('pending.order');
            Route::get('queued/order' , 'queued_order')->name('admin.queued.order');
            Route::post('queued/confirm/{order_id}' , 'queued_to_confirm')->name('admin.queued-confirm');
            Route::get('order/details/{order_id}' , 'admin_order_details')->name('admin.order.details');
            Route::get('confirmed/order' , 'admin_confirmed_order')->name('admin.confirmed.order');
            Route::get('processing/order' , 'admin_processing_order')->name('admin.processing.order');
            Route::get('admin/delivered/order' , 'admin_delivered_order')->name('admin.delivered.order');
            Route::post('pending/confirm/{order_id}' , 'pending_to_confirm')->name('pending-confirm');
            Route::post('confirm/processing/{order_id}' , 'confirm_to_process')->name('confirm-processing');
            Route::post('processing/delivered/{order_id}' , 'process_to_deliver')->name('processing-delivered');
            Route::get('admin/delivering/order' , 'admin_delivering_order')->name('admin.delivering.order');
            Route::get('invoice/download/{order_id}' , 'admin_invoice_download')->name('admin.invoice.download');
        });

        Route::controller(ReturnController::class)->group(function(){
            Route::get('return/request' , 'return_request')->name('return.request');
            Route::post('return/request/approved/{order_id}' , 'return_request_approved')->name('return.request.approved');
            Route::get('complete/return/request' , 'complete_return_request')->name('complete.return.request');

            Route::get('return/request/unapproved/{order_id}' , 'return_request_unapproved')->name('return.request.unapproved');
            Route::get('uncomplete/return/request' , 'uncomplete_return_request')->name('uncomplete.return.request');
        });

        Route::controller(ReportController::class)->group(function(){
            Route::get('report/view' , 'report_view')->name('report.view');
            Route::match(['get', 'post'], 'search/by/date' , 'search_by_date')->name('search-by-date');
            Route::match(['get', 'post'], 'search/by/month' , 'search_by_month')->name('search-by-month');
            Route::match(['get', 'post'], 'search/by/year' , 'search_by_year')->name('search-by-year');
            Route::get('order/by/user' , 'order_by_user')->name('order.by.user');
            Route::post('search/by/user' , 'search_by_user')->name('search-by-user');
        });

        Route::controller(ActiveUserController::class)->group(function(){
            Route::get('/all/clients' , 'all_user')->name('all.users');
            Route::get('/restricted/clients', 'restricted_users')->name('restricted.users');
            Route::get('/client/detail/{id}', 'client_detail')->name('admin.client.detail');
            Route::get('/all/affiliates', 'all_affiliates')->name('all.affiliates');
            Route::get('/affiliate/referrals/{id}', 'get_referral_details')->name('admin.affiliate.referrals');
            Route::delete('/affiliate/delete/{id}', 'delete_affiliate')->name('admin.affiliate.delete');
            Route::post('/affiliate/bulk-delete', 'bulk_delete_affiliates')->name('admin.affiliate.bulk_delete');
            Route::get('/admin/live-chat', 'admin_live_chat')->name('admin.live.chat');
            
            // Affiliate Payout Requests
            Route::get('/all/payouts', 'all_payouts')->name('admin.all.payouts');
            Route::get('/payout/user-details/{id}', 'get_user_payouts')->name('admin.payout.user-details');
            Route::post('/payout/approve/{id}', 'approve_payout')->name('admin.payout.approve');
            Route::post('/payout/reject/{id}', 'reject_payout')->name('admin.payout.reject');

            // User Account Status & Impersonation Management
            Route::post('/client/suspend/{id}', 'suspend_user')->name('admin.client.suspend');
            Route::post('/client/disable/{id}', 'disable_user')->name('admin.client.disable');
            Route::post('/client/reactivate/{id}', 'reactivate_user')->name('admin.client.reactivate');
            Route::get('/client/impersonate/{id}', 'impersonate_user')->name('admin.client.impersonate');
            Route::post('/clients/bulk-email', 'send_bulk_email')->name('admin.clients.bulk_email');
            Route::post('/clients/bulk-email/clear-report', 'clear_bulk_email_report')->name('admin.clients.bulk_email.clear_report');
        });

        Route::controller(ReviewController::class)->group(function(){
            Route::get('pending/review' , 'pending_review')->name('pending.review');
            Route::get('review/approve/{id}' , 'review_approve')->name('review.approve');
            Route::get('publish/review' , 'publish_review')->name('publish.review');
            Route::post('review/delete/{id}' , 'review_delete')->name('review.delete');

            Route::get('student-testimonials', 'student_testimonials')->name('admin.testimonials.index');
            Route::post('student-testimonials/approve/{id}', 'approve_testimonial')->name('admin.testimonials.approve');
            Route::post('student-testimonials/reject/{id}', 'reject_testimonial')->name('admin.testimonials.reject');
            Route::post('student-testimonials/delete/{id}', 'delete_testimonial')->name('admin.testimonials.delete');
            Route::post('student-testimonials/toggle-summary-pill', 'toggle_testimonial_summary_pill')->name('admin.testimonials.toggle_summary_pill');
        });

        Route::controller(SiteSettingController::class)->group(function(){
            Route::get('site/setting' , 'site_setting')->name('site.setting');
            Route::post('site/setting/update' , 'site_setting_update')->name('site.setting.update');
            Route::get('seo/setting' , 'seo_setting')->name('seo.setting');
            Route::post('seo/setting/update', 'seo_setting_update')->name('seo.setting.update');
        });

        // Developer-only System Maintenance Mode controls
        Route::middleware('developer')->controller(MaintenanceController::class)->group(function(){
            Route::get('system/maintenance', 'index')->name('admin.maintenance.index');
            Route::post('system/maintenance/settings', 'update')->name('admin.maintenance.update');
            Route::post('system/maintenance/toggle', 'toggle')->name('admin.maintenance.toggle');
        });

        // Developer-only Admin 2FA Security controls & Security Logs
        Route::middleware('developer')->controller(AdminTwoFactorSettingController::class)->group(function(){
            Route::get('system/two-factor', 'index')->name('admin.security.2fa.index');
            Route::post('system/two-factor/toggle', 'toggle')->name('admin.security.2fa.toggle');
            Route::get('system/security-logs', 'securityLogs')->name('admin.security.logs.index');
        });

        Route::controller(RecognitionTierController::class)->group(function(){
            Route::get('recognition/tiers', 'all_tiers')->name('all.recognition.tiers');
            Route::post('recognition/tier/store', 'store_tier')->name('admin.store.recognition.tier');
            Route::get('recognition-tier/edit/{id}', 'edit_tier');
            Route::post('recognition/tier/update', 'update_tier')->name('admin.update.recognition.tier');
            Route::get('recognition/tier/delete/{id}', 'delete_tier')->name('admin.delete.recognition.tier');
        });

        Route::middleware('developer')->get('run-migrations-secure', function() {
            try {
                \Illuminate\Support\Facades\Artisan::call('migrate');
                return "Migrations run successfully!<br><pre>" . \Illuminate\Support\Facades\Artisan::output() . "</pre>";
            } catch (\Exception $e) {
                return "Failed to run migrations: " . $e->getMessage();
            }
        })->name('admin.run.migrations.secure');

        Route::controller(RoleController::class)->group(function(){
            Route::get('all/permission', 'all_permission')->name('all.permission');
            Route::get('add/permission', 'add_permission')->name('add.permission');
            Route::post('store/permission', 'store_permission')->name('store.permission');
            Route::get('edit/permission/{id}' , 'edit_permission')->name('edit.permission');
            Route::post('update/permission', 'update_permission')->name('update.permission');
            Route::post('delete/permission/{id}', 'delete_permission')->name('delete.permission');

            Route::get('all/roles', 'all_roles')->name('all.roles');
            Route::get('add/roles', 'add_roles')->name('add.roles');
            Route::post('store/roles', 'store_roles')->name('store.roles');
            Route::get('edit/roles/{id}', 'edit_roles')->name('edit.roles');
            Route::post('update/roles', 'update_roles')->name('update.roles');
            Route::post('delete/roles/{id}' , 'delete_roles')->name('delete.roles');

            Route::get('add/roles/permission', 'add_roles_permission')->name('add.roles.permission');
            Route::post('store/role/permission', 'role_permisssion_store')->name('role.permission.store');
            Route::get('all/roles/permission', 'all_roles_permission')->name('all.roles.permission');
            Route::get('edit/roles/permission/{id}', 'admin_roles_edit')->name('admin.edit.roles.permission');
            Route::post('update/roles/permission/{id}', 'admin_roles_update')->name('admin.roles.permission.update');
            Route::post('delete/roles/permission/{id}', 'admin_roles_delete')->name('admin.delete.roles.permission');
        });

        Route::controller(ExpertManagementController::class)->group(function () {
            // Categories
            Route::get('lifestyle/categories', 'categoriesList')->name('admin.lifestyle.categories');
            Route::get('lifestyle/categories/add', 'categoryAdd')->name('admin.lifestyle.categories.add');
            Route::post('lifestyle/categories/store', 'categoryStore')->name('admin.lifestyle.categories.store');
            Route::get('lifestyle/categories/edit/{id}', 'categoryEdit')->name('admin.lifestyle.categories.edit');
            Route::post('lifestyle/categories/update', 'categoryUpdate')->name('admin.lifestyle.categories.update');
            Route::get('lifestyle/categories/delete/{id}', 'categoryDelete')->name('admin.lifestyle.categories.delete');
            
            // Experts
            Route::get('lifestyle/experts', 'expertsList')->name('admin.lifestyle.experts');
            Route::get('lifestyle/experts/add', 'expertAdd')->name('admin.lifestyle.experts.add');
            Route::post('lifestyle/experts/store', 'expertStore')->name('admin.lifestyle.experts.store');
            Route::get('lifestyle/experts/edit/{id}', 'expertEdit')->name('admin.lifestyle.experts.edit');
            Route::post('lifestyle/experts/update', 'expertUpdate')->name('admin.lifestyle.experts.update');
            Route::get('lifestyle/experts/delete/{id}', 'expertDelete')->name('admin.lifestyle.experts.delete');
            Route::get('lifestyle/experts/inactive/{id}', 'expertInactive')->name('admin.lifestyle.experts.inactive');
            Route::get('lifestyle/experts/active/{id}', 'expertActive')->name('admin.lifestyle.experts.active');

            // Health Tips
            Route::get('lifestyle/tips', 'tipsList')->name('admin.lifestyle.tips');
            Route::get('lifestyle/tips/add', 'tipAdd')->name('admin.lifestyle.tips.add');
            Route::post('lifestyle/tips/store', 'tipStore')->name('admin.lifestyle.tips.store');
            Route::get('lifestyle/tips/edit/{id}', 'tipEdit')->name('admin.lifestyle.tips.edit');
            Route::post('lifestyle/tips/update', 'tipUpdate')->name('admin.lifestyle.tips.update');
            Route::get('lifestyle/tips/delete/{id}', 'tipDelete')->name('admin.lifestyle.tips.delete');

            // Bookings
            Route::get('lifestyle/bookings', 'bookingsList')->name('admin.lifestyle.bookings');
            Route::post('lifestyle/bookings/status', 'bookingUpdateStatus')->name('admin.lifestyle.bookings.status');

            // Custom Item Requests
            Route::get('lifestyle/requests', 'itemRequestsList')->name('admin.lifestyle.requests');
            Route::post('lifestyle/requests/respond', 'itemRequestRespond')->name('admin.lifestyle.requests.respond');
            Route::get('lifestyle/requests/delete/{id}', 'itemRequestDelete')->name('admin.lifestyle.requests.delete');
            Route::post('lifestyle/requests/bulk-delete', 'itemRequestBulkDelete')->name('admin.lifestyle.requests.bulk_delete');

            // Blog Posts
            Route::get('lifestyle/blogs', 'blogsList')->name('admin.lifestyle.blogs');
            Route::get('lifestyle/blogs/add', 'blogAdd')->name('admin.lifestyle.blogs.add');
            Route::post('lifestyle/blogs/store', 'blogStore')->name('admin.lifestyle.blogs.store');
            Route::get('lifestyle/blogs/edit/{id}', 'blogEdit')->name('admin.lifestyle.blogs.edit');
            Route::post('lifestyle/blogs/update', 'blogUpdate')->name('admin.lifestyle.blogs.update');
            Route::get('lifestyle/blogs/delete/{id}', 'blogDelete')->name('admin.lifestyle.blogs.delete');

            // Blog Categories
            Route::get('lifestyle/blog-categories', 'blogCategoriesList')->name('admin.lifestyle.blog_categories');
            Route::get('lifestyle/blog-categories/add', 'blogCategoryAdd')->name('admin.lifestyle.blog_categories.add');
            Route::post('lifestyle/blog-categories/store', 'blogCategoryStore')->name('admin.lifestyle.blog_categories.store');
            Route::get('lifestyle/blog-categories/edit/{id}', 'blogCategoryEdit')->name('admin.lifestyle.blog_categories.edit');
            Route::post('lifestyle/blog-categories/update', 'blogCategoryUpdate')->name('admin.lifestyle.blog_categories.update');
            Route::get('lifestyle/blog-categories/delete/{id}', 'blogCategoryDelete')->name('admin.lifestyle.blog_categories.delete');
        });

        Route::controller(ComplaintController::class)->group(function(){
            Route::get('complaints', 'admin_complaints')->name('admin.complaints');
            Route::post('complaints/respond', 'respond_complaint')->name('admin.complaints.respond');
            Route::get('complaints/delete/{id}', 'delete_complaint')->name('admin.complaints.delete');
        });

        Route::controller(\App\Http\Controllers\Back\BulkOrderController::class)->group(function(){
            Route::get('bulk-orders', 'index')->name('admin.bulk.orders.index');
            Route::get('bulk-orders/sent-quotations', 'sentQuotations')->name('admin.bulk.sent.quotations');
            Route::get('bulk-orders/eligible-products', 'eligibleProducts')->name('admin.bulk.eligible.products');
            Route::post('bulk-orders/eligible-products/toggle/{id}', 'toggleEligible')->name('admin.bulk.eligible.toggle');
            Route::get('bulk-orders/{id}', 'show')->name('admin.bulk.orders.show');
            Route::post('bulk-orders/{id}/quote', 'saveQuote')->name('admin.bulk.orders.quote.save');
            Route::post('bulk-orders/{id}/status', 'updateStatus')->name('admin.bulk.orders.status');
            Route::post('bulk-orders/{id}/delete', 'destroy')->name('admin.bulk.orders.delete');
        });

    });


});

Route::prefix('/expert')->namespace('App\Http\Controllers\Back')->group(function(){
    Route::middleware(['auth', 'role:expert'])->group(function () {
        Route::controller(ExpertDashboardController::class)->group(function(){
            Route::get('dashboard', 'dashboard')->name('expert.dashboard');
            Route::post('profile/update', 'updateProfile')->name('expert.profile.update');
            Route::get('bookings', 'bookings')->name('expert.bookings');
            Route::post('bookings/status', 'updateBookingStatus')->name('expert.bookings.status');
            Route::get('availability', 'availability')->name('expert.availability');
            Route::post('availability/update', 'updateAvailability')->name('expert.availability.update');
            Route::get('logout', 'logout')->name('expert.logout');
        });
    });
});

require __DIR__.'/auth.php';

if (config('app.env') === 'local') {
    Route::get('back/assets/images/{any}', function ($any) {
        return redirect('https://smartgroceries.org/back/assets/images/' . $any);
    })->where('any', '.*');

    Route::get('front/assets/imgs/{any}', function ($any) {
        return redirect('https://smartgroceries.org/front/assets/imgs/' . $any);
    })->where('any', '.*');
}

Route::get('/sync-assets-hostinger', function() {
    $expectedKey = env('HOSTINGER_SYNC_KEY');
    if (empty($expectedKey) || !hash_equals($expectedKey, (string) request('key'))) {
        return response('Unauthorized', 403);
    }

    $src = base_path('public');
    $dst = base_path('../public_html');

    if (!file_exists($dst)) {
        return "Error: Destination public_html directory not found at: " . $dst;
    }

    $syncCount = 0;
    $copyDirectory = function($src, $dst) use (&$copyDirectory, &$syncCount) {
        $dir = opendir($src);
        if (!$dir) return;
        @mkdir($dst, 0755, true);
        while (false !== ($file = readdir($dir))) {
            if ($file !== '.' && $file !== '..') {
                $srcFile = $src . '/' . $file;
                $dstFile = $dst . '/' . $file;
                if (is_dir($srcFile)) {
                    $copyDirectory($srcFile, $dstFile);
                } else {
                    if (copy($srcFile, $dstFile)) {
                        $syncCount++;
                    }
                }
            }
        }
        closedir($dir);
    };

    $copyDirectory($src, $dst);
    return "Sync completed! Copied " . $syncCount . " files to public_html.";
});

// Test route to preview the custom 419 error page
Route::get('/error-419', function () {
    return view('errors.419');
});

Route::middleware(['auth'])->group(function() {
    Route::get('/affiliate/payout/receipt/{id}', [App\Http\Controllers\Back\ActiveUserController::class, 'payout_receipt'])->name('affiliate.payout.receipt');
    Route::get('/admin/impersonate/leave', [App\Http\Controllers\Back\ActiveUserController::class, 'stop_impersonate'])->name('admin.impersonate.leave');
});



