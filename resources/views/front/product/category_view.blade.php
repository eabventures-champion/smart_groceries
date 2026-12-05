@extends('front.master')
@section('content')
@section('title')
    {{ $breadcat->category_name }} Category — Smart Groceries & Delivery
@endsection

@include('front.product.category_catalog_layout', [
    'heroParentCat' => $breadcat,
    'breadsubcat' => null,
    'heroTitle' => $breadcat->category_name,
    'heroSubtitle' => 'Fresh ' . strtolower($breadcat->category_name) . ' essentials delivered fast to your doorstep.',
    'allPillLabel' => 'All Items',
    'activeSubcats' => $filter_subcategory ?? [],
    'defaultSubcatSlug' => '',
])
@endsection
