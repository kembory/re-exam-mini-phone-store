@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="display-6 fw-bold">
            <i class="fas fa-shopping-cart me-2"></i>Shopping Cart
        </h1>
    </div>
</div>

@if(empty($cart))
    <div class="card card-modern border-0 shadow-sm text-center p-5">
        <i class="fas fa-shopping-cart text-muted mb-4" style="font-size: 5rem; opacity: 0.3;"></i>
        <h3 class="mb-3">Your cart is empty</h3>
        <p class="text-muted mb-4">Start shopping and add items to your cart!</p>
        <a href="{{ route('home') }}" class="btn btn-primary-modern btn-modern btn-lg">
            <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
        </a>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            @foreach($cart as $id => $item)
                <div class="card card-modern mb-3 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <img src="{{ $item['image_url'] }}" class="img-fluid rounded-3" alt="{{ $item['name'] }}">
                            </div>
                            <div class="col-md-4">
                                <h5 class="fw-bold mb-1">{{ $item['name'] }}</h5>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-tag me-1"></i>${{ number_format($item['price'], 2) }} each
                                </p>
                            </div>
                            <div class="col-md-3">
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center gap-2">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['stock'] }}" class="form-control" style="border-radius: 10px; width: 80px;">
                                    <button type="submit" class="btn btn-sm btn-primary-modern btn-modern">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-2 text-center">
                                <p class="fw-bold fs-5 mb-0 text-primary">
                                    ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                </p>
                            </div>
                            <div class="col-md-1 text-end">
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle" style="width: 40px; height: 40px;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="col-lg-4">
            <div class="card card-modern border-0 shadow-lg sticky-top" style="top: 20px;">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-receipt me-2"></i>Order Summary
                    </h4>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Items ({{ count($cart) }})</span>
                        <span class="fw-semibold">${{ number_format($total, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success fw-semibold">FREE</span>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fs-5 fw-bold">Total</span>
                        <span class="fs-4 fw-bold text-primary">${{ number_format($total, 2) }}</span>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('checkout.index') }}" class="btn btn-accent btn-modern btn-lg">
                            <i class="fas fa-lock me-2"></i>Proceed to Checkout
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-modern">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                    </div>

                    <div class="mt-4 p-3 rounded-3" style="background: #f1f5f9;">
                        <p class="mb-0 text-center small">
                            <i class="fas fa-shield-alt text-success me-1"></i>
                            Secure checkout guaranteed
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
