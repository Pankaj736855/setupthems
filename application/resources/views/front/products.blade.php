@extends('front.layouts.app')
@php
    $seoData = !empty($slugcategory) ? $slugcategory : $seotags;
@endphp
@section('title', $seoData->meta_title ?? 'Website')
@section('meta_description', $seoData->meta_desc ?? '')
@section('meta_keywords', $seoData->meta_keyword ?? '')
@push('headcode')
    {!! $seoData->head_code ?? '' !!}
@endpush
@push('bodycode')
    {!! $seoData->body_code ?? '' !!}
    @include('front.partials.popform')
@endpush
@section('content')

<main>
    <div class="sisf-banner position-relative">
        <div class="banner-img">
        <figure>
            @if(!empty($slugcategory->bc_img))
                <img src="{{ asset('basedir/uploads/category/'.$slugcategory->bc_img); }}" alt="{{ $slugcategory->bc_img_alt; }}">
            @else
                <img src="{{ asset('basedir/image/products-bg.webp'); }}" alt="{{ (isset($slugcategory))?$slugcategory->bc_img_alt:''; }}">
            @endif
        </figure>
        </div>
        <div class="sisf-page-title sisf-m sisf-title--standard sisf-alignment--center">
        <div class="sisf-m-inner">
            <div class="sisf-m-content sisf-content-grid ">
                <h1 class="sisf-m-title entry-title">
                    {{ (isset($slugcategory))?$slugcategory->title:'Products'; }}
                </h1>
            </div>
        </div>
        </div>
    </div>

    <div class="sisf-page-section section">
        <div class="sisf-grid sisf-layout--template">
            <div class="sisf-grid-inner container">
                <div class="sisf-shop-results">
                <p class="product-result-count">
                    Showing @if(isset($datacat))
                        {{ $datacat->category_name; }}
                    @elseif(isset($_GET['p']))
                        Search : "Search"
                    @else
                        Products
                    @endif {{ count($allproducts); }} results</p>
                    <div class="product-ordering custom-category-dropdown">
                        <button type="button" class="category-btn" id="categoryBtn">
                            Categories
                            <span class="category-arrow">▼</span>
                        </button>
                        <ul class="category-menu" id="categoryMenu">
                            @foreach($categories as $category)
                                <li>
                                    <a href="{{ url('products/'.$category->slug) }}">
                                        {{ $category->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="row">
                    @foreach($allproducts as $product)
                    <div class="col-lg-2 col-md-6 col-6 mb-4">
                        <div class="product-category-list-item">
                            <div class="sisf-product-inner sisf-e-inner">
                                <div class="sisf-product-image">
                                    <a href="{{ url('/product/'.$product->slug); }}">
                                        <figure>
                                            @if(!empty($product->display_img))
                                            <img src="{{ asset('basedir/uploads/products/'.$product->display_img); }}" class="image-fluid" alt="{{ $product->display_img_alt; }}">
                                            @else
                                            <img src="{{ asset('basedir/image/no-img.jpg'); }}" class="image-fluid" alt="{{ $product->display_img_alt; }}">
                                            @endif
                                        </figure>
                                    </a>
                                </div>
                                <div class="sisf-e-product-content text-center">
                                    <div class="sisf-product-categories sisf-e-info mt-3 mb-1">
                                    <a href="">{{ $product->category_name; }}</a>
                                    </div>
                                    <h3 class="sisf-e-product-title sisf-e-title entry-title text-center">
                                        <a class="sisf-e-product-title-link shop-product" href="{{ url('/product/'.$product->slug); }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $product->title; }}">{{ $product->title; }}</a>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</main>

@push('scripts')

<script>
document.addEventListener("DOMContentLoaded", function () {
    const categoryBtn = document.getElementById("categoryBtn");
    const categoryMenu = document.getElementById("categoryMenu");
    if (!categoryBtn || !categoryMenu) {
        return;
    }
    categoryBtn.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        categoryMenu.classList.toggle("show");
        categoryBtn.classList.toggle("active");
    });
    document.addEventListener("click", function (e) {
        if (!e.target.closest(".custom-category-dropdown")) {
            categoryMenu.classList.remove("show");
            categoryBtn.classList.remove("active");
        }
    });
});
</script>

@endpush
@endsection