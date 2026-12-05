@extends('front.master')
@section('content')
@section('title')
My Wishlist — Smart Groceries & Delivery
@endsection

<div class="sg-wish-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-10 col-lg-12 m-auto">

                {{-- Compact Wishlist Header Card --}}
                <div class="sg-wish-header">
                    <div class="sg-wish-header-left">
                        <nav class="sg-wish-breadcrumb" aria-label="Breadcrumb">
                            <a href="/"><i class="fi-rs-home"></i> Home</a>
                            <span class="sg-bc-sep">/</span>
                            <span class="sg-bc-current">Wishlist</span>
                        </nav>
                        <div class="sg-wish-title-row">
                            <h1 class="sg-wish-title">My Wishlist</h1>
                            <span class="sg-wish-count-pill">
                                <span id="wishCountHeader">0</span> saved
                            </span>
                        </div>
                        <p class="sg-wish-subtitle">Save your favorite groceries and push them straight to your cart anytime.</p>
                    </div>

                    <div class="sg-wish-header-actions">
                        <button type="button" class="sg-wish-btn-moveall d-none" id="moveAllToCartBtn" onclick="moveAllWishlistToCart()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            <span>Push All to Cart</span>
                        </button>
                        <button type="button" class="sg-wish-btn-delete d-none" id="bulkDeleteWishlistBtn" onclick="bulkDeleteWishlist()">
                            <i class="fi-rs-trash"></i>
                            <span>Delete Selected</span>
                        </button>
                        <a href="{{ route('shop.page') }}" class="sg-wish-btn-shop">
                            Continue Shopping
                        </a>
                    </div>
                </div>

                {{-- Desktop Wishlist Table Card --}}
                <div id="wishlist-table-container" class="sg-wish-card d-none d-md-block">
                    <div class="table-responsive shopping-summery">
                        <table class="table table-wishlist align-middle mb-0">
                            <thead>
                                <tr class="main-heading">
                                    <th style="width: 52px; text-align: center;">
                                        <input class="form-check-input sg-wish-check" type="checkbox" id="selectAllWishlist" onclick="toggleSelectAllWishlist(this)">
                                    </th>
                                    <th scope="col">Product</th>
                                    <th scope="col">Price</th>
                                    <th scope="col" class="text-center">Quick Add</th>
                                    <th scope="col" class="end text-center">Remove</th>
                                </tr>
                            </thead>
                            <tbody id="wishlist"></tbody>
                        </table>
                    </div>
                </div>

                {{-- Mobile View Wishlist Cards --}}
                <div id="wishlist-mobile-container" class="d-block d-md-none mb-4"></div>

                {{-- Empty Wishlist State --}}
                <div id="wishlist-empty-state" class="d-none sg-wish-empty-wrap">
                    <div class="sg-wish-empty-card">
                        <div class="sg-wish-empty-ring">
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#e11d48" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </div>
                        <h3 class="sg-wish-empty-title">Your wishlist is empty</h3>
                        <p class="sg-wish-empty-desc">
                            Tap the heart icon on any grocery item to save it here for quick one-click checkout later.
                        </p>
                        <div class="sg-wish-empty-actions">
                            <a href="{{ route('shop.page') }}" class="sg-wish-btn-moveall">
                                <span>Explore Products</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                            <a href="{{ url('/') }}" class="sg-wish-btn-shop">Back to Home</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .sg-wish-page {
        padding: 28px 0 72px;
        background: #f8fafc;
        min-height: 62vh;
        font-family: 'Inter', sans-serif;
    }

    /* Header Card */
    .sg-wish-header {
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 22px 26px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.03);
    }
    .sg-wish-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }
    .sg-wish-breadcrumb a {
        color: #3bb77e;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .sg-bc-sep { color: #cbd5e1; }
    .sg-bc-current { color: #64748b; }
    .sg-wish-title-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .sg-wish-title {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #253d4e;
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .sg-wish-count-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 12px;
        border-radius: 999px;
        background: #dcfce7;
        color: #15803d;
        font-size: 12.5px;
        font-weight: 700;
        border: 1px solid #bbf7d0;
    }
    .sg-wish-subtitle {
        margin: 6px 0 0;
        font-size: 13.5px;
        color: #64748b;
    }
    .sg-wish-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    /* Action Buttons */
    .sg-wish-btn-moveall {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 18px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
        color: #ffffff !important;
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none !important;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(59, 183, 126, 0.28);
        transition: all 0.2s ease;
    }
    .sg-wish-btn-moveall:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 12px 24px rgba(59, 183, 126, 0.38);
        color: #ffffff !important;
    }
    .sg-wish-btn-moveall:disabled {
        opacity: 0.65;
        cursor: wait;
    }
    .sg-wish-btn-delete {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 14px;
        border-radius: 12px;
        background: #fff5f5;
        border: 1px solid #fecaca;
        color: #dc2626;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .sg-wish-btn-delete:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }
    .sg-wish-btn-shop {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #dbe4ee;
        color: #253d4e !important;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .sg-wish-btn-shop:hover {
        border-color: #3bb77e;
        color: #3bb77e !important;
        background: #f0fdf4;
    }

    /* Desktop Wishlist Table Card */
    .sg-wish-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.035);
        overflow: hidden;
    }
    .sg-wish-card table.table-wishlist {
        border: none !important;
    }
    .sg-wish-card table.table-wishlist thead tr {
        background: #f8fafc !important;
        border-bottom: 1px solid #eef2f6 !important;
    }
    .sg-wish-card table.table-wishlist thead th {
        background: transparent !important;
        border: none !important;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        padding: 14px 18px !important;
    }
    .sg-wish-card table.table-wishlist tbody tr {
        border-bottom: 1px solid #f1f5f9 !important;
        transition: background-color 0.16s ease;
    }
    .sg-wish-card table.table-wishlist tbody tr:last-child {
        border-bottom: none !important;
    }
    .sg-wish-card table.table-wishlist tbody tr:hover {
        background-color: #fafcfb !important;
    }
    .sg-wish-card table.table-wishlist tbody td {
        border: none !important;
        background: transparent !important;
        padding: 15px 18px !important;
        vertical-align: middle !important;
    }
    .sg-wish-check {
        width: 18px !important;
        height: 18px !important;
        border-radius: 5px !important;
        border: 1.5px solid #cbd5e1 !important;
        cursor: pointer;
        display: block !important;
        margin: 0 auto !important;
    }
    .sg-wish-check:checked {
        background-color: #3bb77e !important;
        border-color: #3bb77e !important;
    }
    .sg-wish-prod-link {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        text-decoration: none !important;
    }
    .sg-wish-thumb {
        width: 64px;
        height: 64px;
        object-fit: contain;
        border-radius: 13px;
        background: #f8fafc;
        border: 1px solid #eef2f6;
        padding: 4px;
        flex-shrink: 0;
    }
    .sg-wish-prod-name {
        font-family: 'Outfit', sans-serif;
        font-size: 15.5px;
        font-weight: 700;
        color: #253d4e;
        margin: 0;
        transition: color 0.15s ease;
    }
    .sg-wish-prod-link:hover .sg-wish-prod-name {
        color: #3bb77e;
    }
    .sg-wish-price {
        font-family: 'Outfit', sans-serif;
        font-size: 17px;
        font-weight: 800;
        color: #3bb77e;
        margin: 0;
        white-space: nowrap;
    }
    .sg-wish-old-price {
        font-size: 13px;
        font-weight: 600;
        color: #94a3b8;
        text-decoration: line-through;
        margin-left: 6px;
    }
    .sg-wish-add-one {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        border: 1px solid #bbf7d0;
        background: #ecfdf5;
        color: #15803d;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.18s ease;
    }
    .sg-wish-add-one:hover {
        background: #3bb77e;
        border-color: #3bb77e;
        color: #ffffff;
    }
    .sg-wish-remove-btn {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #eef2f6;
        color: #94a3b8 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .sg-wish-remove-btn:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #ef4444 !important;
    }

    /* Mobile Wishlist Card */
    .sg-wish-mobile-card {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 16px;
        padding: 12px;
        margin-bottom: 12px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    }
    .sg-wish-mobile-thumb {
        width: 64px;
        height: 64px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #eef2f6;
        padding: 4px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .sg-wish-mobile-thumb img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .sg-wish-mobile-info {
        flex: 1;
        min-width: 0;
    }
    .sg-wish-mobile-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    /* Empty State */
    .sg-wish-empty-wrap {
        display: flex;
        justify-content: center;
        padding: 20px 0;
    }
    .sg-wish-empty-card {
        width: 100%;
        max-width: 500px;
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 24px;
        padding: 46px 30px;
        text-align: center;
        box-shadow: 0 12px 36px rgba(15, 23, 42, 0.04);
    }
    .sg-wish-empty-ring {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
        border: 1px solid #fecdd3;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }
    .sg-wish-empty-title {
        font-family: 'Outfit', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 10px;
    }
    .sg-wish-empty-desc {
        font-size: 14.5px;
        color: #64748b;
        line-height: 1.6;
        max-width: 370px;
        margin: 0 auto 24px;
    }
    .sg-wish-empty-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    @media (max-width: 767px) {
        .sg-wish-page {
            padding: 16px 0 48px;
        }
        .sg-wish-header {
            padding: 16px 18px;
            border-radius: 16px;
        }
        .sg-wish-title {
            font-size: 22px;
        }
        .sg-wish-header-actions {
            width: 100%;
        }
        .sg-wish-btn-moveall,
        .sg-wish-btn-shop,
        .sg-wish-btn-delete {
            flex: 1;
            justify-content: center;
            padding: 10px 12px;
            font-size: 13px;
        }
        .sg-wish-empty-actions a {
            width: 100%;
        }
    }
</style>

@endsection
