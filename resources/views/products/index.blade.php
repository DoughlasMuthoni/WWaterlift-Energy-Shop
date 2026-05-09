@extends('layouts.app')
@section('title', isset($categoryModel) ? $categoryModel->name.' | Waterlift Energy' : 'All Products | Waterlift Energy Limited')
@section('meta_description', 'Browse our full range of elevated towers, solar water heaters, heatpumps, and booster pumps.')

@php $pageType = 'product_list'; $pageName = 'Product Listing'; @endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <x-breadcrumb :crumbs="['Home' => route('home'), 'Products' => '#']" />

    <h1 class="text-2xl font-bold text-dark-text mt-4 mb-6">
        {{ isset($categoryModel) ? $categoryModel->name : 'All Products' }}
    </h1>

    @livewire('product-filter')

</div>
@endsection
