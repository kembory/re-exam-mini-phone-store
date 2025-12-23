@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="row mb-5">
    <div class="col">
        <h1 class="display-4 fw-bold text-center mb-4">About Phone MiniShop</h1>
        <p class="lead text-center text-muted">Your trusted destination for the latest smartphones</p>
    </div>
</div>

<div class="row g-5 mb-5">
    <div class="col-lg-6">
        <div class="card card-modern border-0 shadow-sm h-100 p-4">
            <div class="text-center mb-4">
                <i class="fas fa-mobile-alt text-primary" style="font-size: 4rem;"></i>
            </div>
            <h3 class="fw-bold mb-3">Who We Are</h3>
            <p class="text-muted">Phone MiniShop is a leading online retailer specializing in the latest smartphones, tablets, and mobile accessories. Founded in 2020, we've been committed to providing our customers with authentic products, competitive prices, and exceptional service.</p>
            <p class="text-muted">We partner directly with major brands to ensure you receive genuine products with full warranty coverage.</p>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-modern border-0 shadow-sm h-100 p-4">
            <div class="text-center mb-4">
                <i class="fas fa-award text-warning" style="font-size: 4rem;"></i>
            </div>
            <h3 class="fw-bold mb-3">Our Mission</h3>
            <p class="text-muted">Our mission is to make cutting-edge mobile technology accessible to everyone. We strive to offer the best selection of smartphones at competitive prices while maintaining the highest standards of customer service.</p>
            <p class="text-muted">We believe in building lasting relationships with our customers through trust, quality, and reliability.</p>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3 text-center">
        <div class="card card-modern border-0 shadow-sm p-4">
            <i class="fas fa-shipping-fast text-primary mb-3" style="font-size: 3rem;"></i>
            <h5 class="fw-bold mb-2">Free Shipping</h5>
            <p class="text-muted mb-0">On all orders over $500</p>
        </div>
    </div>
    <div class="col-md-3 text-center">
        <div class="card card-modern border-0 shadow-sm p-4">
            <i class="fas fa-shield-alt text-success mb-3" style="font-size: 3rem;"></i>
            <h5 class="fw-bold mb-2">Secure Payment</h5>
            <p class="text-muted mb-0">100% secure transactions</p>
        </div>
    </div>
    <div class="col-md-3 text-center">
        <div class="card card-modern border-0 shadow-sm p-4">
            <i class="fas fa-headset text-info mb-3" style="font-size: 3rem;"></i>
            <h5 class="fw-bold mb-2">24/7 Support</h5>
            <p class="text-muted mb-0">Dedicated customer service</p>
        </div>
    </div>
    <div class="col-md-3 text-center">
        <div class="card card-modern border-0 shadow-sm p-4">
            <i class="fas fa-undo text-warning mb-3" style="font-size: 3rem;"></i>
            <h5 class="fw-bold mb-2">Easy Returns</h5>
            <p class="text-muted mb-0">30-day return policy</p>
        </div>
    </div>
</div>
@endsection
