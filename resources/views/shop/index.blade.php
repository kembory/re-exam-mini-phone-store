@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Slideshow -->
<div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner rounded-4 overflow-hidden">
        <div class="carousel-item active">
            <div class="p-5 text-white" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); min-height: 400px;">
                <div class="row align-items-center h-100">
                    <div class="col-lg-6">
                        <h1 class="display-3 fw-bold mb-3">New iPhone 15 Pro</h1>
                        <p class="lead mb-4">Experience titanium. So strong. So light. So Pro.</p>
                        <a href="{{ route('shop') }}" class="btn btn-light btn-modern btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>Shop Now
                        </a>
                    </div>
                    <div class="col-lg-6 text-center">
                        <i class="fas fa-mobile-alt" style="font-size: 15rem; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <div class="p-5 text-white" style="background: linear-gradient(135deg, #ec4899 0%, #f43f5e 100%); min-height: 400px;">
                <div class="row align-items-center h-100">
                    <div class="col-lg-6">
                        <h1 class="display-3 fw-bold mb-3">Special Discount</h1>
                        <p class="lead mb-4">Up to 20% off on selected phones</p>
                        <a href="{{ route('shop') }}" class="btn btn-light btn-modern btn-lg">
                            <i class="fas fa-tag me-2"></i>View Deals
                        </a>
                    </div>
                    <div class="col-lg-6 text-center">
                        <i class="fas fa-percent" style="font-size: 15rem; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <div class="p-5 text-white" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); min-height: 400px;">
                <div class="row align-items-center h-100">
                    <div class="col-lg-6">
                        <h1 class="display-3 fw-bold mb-3">Free Shipping</h1>
                        <p class="lead mb-4">On all orders over $500</p>
                        <a href="{{ route('shop') }}" class="btn btn-light btn-modern btn-lg">
                            <i class="fas fa-truck me-2"></i>Start Shopping
                        </a>
                    </div>
                    <div class="col-lg-6 text-center">
                        <i class="fas fa-shipping-fast" style="font-size: 15rem; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Discount Products -->
@if($discountProducts->count() > 0)
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="fas fa-percentage text-danger me-2"></i>Special Discounts
        </h2>
        <a href="{{ route('shop') }}" class="text-decoration-none">View All <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
        @foreach($discountProducts as $product)
            <div class="col-lg-3 col-md-6">
                @include('partials.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>
@endif

<!-- New Arrivals -->
@if($newArrivals->count() > 0)
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="fas fa-star text-warning me-2"></i>New Arrivals
        </h2>
        <a href="{{ route('shop') }}" class="text-decoration-none">View All <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
        @foreach($newArrivals as $product)
            <div class="col-lg-3 col-md-6">
                @include('partials.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>
@endif

<!-- Bestsellers -->
@if($bestsellers->count() > 0)
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="fas fa-crown text-warning me-2"></i>Bestsellers
        </h2>
        <a href="{{ route('shop') }}" class="text-decoration-none">View All <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
        @foreach($bestsellers as $product)
            <div class="col-lg-3 col-md-6">
                @include('partials.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>
@endif

<!-- Trending Products -->
@if($trending->count() > 0)
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="fas fa-fire text-danger me-2"></i>Trending Now
        </h2>
        <a href="{{ route('shop') }}" class="text-decoration-none">View All <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
        @foreach($trending as $product)
            <div class="col-lg-3 col-md-6">
                @include('partials.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
