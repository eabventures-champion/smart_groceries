@extends('front.master')
@section('content')
@section('title')
    {{ $breadsubcat->category->category_name }} > {{ $breadsubcat->subcategory_name }} Subcategory — Smart Groceries & Delivery
@endsection

@php
    $activeSubcats = !empty($filter_subcategory)
        ? $filter_subcategory
        : (empty(request('category')) ? [$breadsubcat->subcategory_slug] : []);
@endphp

@include('front.product.category_catalog_layout', [
    'heroParentCat' => $breadsubcat->category,
    'breadsubcat' => $breadsubcat,
    'heroTitle' => $breadsubcat->subcategory_name,
    'heroSubtitle' => 'Browse fresh ' . strtolower($breadsubcat->subcategory_name) . ' in ' . $breadsubcat->category->category_name . ', delivered fast to your doorstep.',
    'allPillLabel' => 'All ' . $breadsubcat->category->category_name,
    'activeSubcats' => $activeSubcats,
    'defaultSubcatSlug' => $breadsubcat->subcategory_slug,
])
@endsection
