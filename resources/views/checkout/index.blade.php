@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="display-6 fw-bold">
            <i class="fas fa-credit-card me-2"></i>Checkout
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Cart</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-modern border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">
                    <i class="fas fa-shipping-fast me-2 text-primary"></i>Shipping Information
                </h4>

                <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="customer_name" class="form-label fw-semibold">
                                <i class="fas fa-user me-1"></i>Full Name *
                            </label>
                            <input type="text" name="customer_name" id="customer_name"
                                   class="form-control form-control-lg @error('customer_name') is-invalid @enderror"
                                   value="{{ old('customer_name') }}"
                                   placeholder="John Doe"
                                   style="border-radius: 10px;" required>
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="customer_email" class="form-label fw-semibold">
                                <i class="fas fa-envelope me-1"></i>Email *
                            </label>
                            <input type="email" name="customer_email" id="customer_email"
                                   class="form-control form-control-lg @error('customer_email') is-invalid @enderror"
                                   value="{{ old('customer_email') }}"
                                   placeholder="john@example.com"
                                   style="border-radius: 10px;" required>
                            @error('customer_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="customer_phone" class="form-label fw-semibold">
                                <i class="fas fa-phone me-1"></i>Phone *
                            </label>
                            <input type="text" name="customer_phone" id="customer_phone"
                                   class="form-control form-control-lg @error('customer_phone') is-invalid @enderror"
                                   value="{{ old('customer_phone') }}"
                                   placeholder="+855 12 345 678"
                                   style="border-radius: 10px;" required>
                            @error('customer_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="shipping_address" class="form-label fw-semibold">
                                <i class="fas fa-map-marker-alt me-1"></i>Shipping Address *
                            </label>
                            <textarea name="shipping_address" id="shipping_address" rows="4"
                                      class="form-control form-control-lg @error('shipping_address') is-invalid @enderror"
                                      placeholder="123 Main Street, City, State, ZIP"
                                      style="border-radius: 10px;" required>{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card card-modern border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">
                    <i class="fas fa-credit-card me-2 text-primary"></i>Payment Method
                </h4>

                <div class="form-check mb-3 p-3 border rounded-3">
                    <input class="form-check-input" type="radio" name="payment_method" id="stripe" value="stripe" form="checkoutForm" checked>
                    <label class="form-check-label fw-semibold" for="stripe">
                        <i class="fab fa-cc-stripe me-2 text-primary"></i>Credit/Debit Card (Stripe)
                    </label>
                </div>

                <div class="form-check p-3 border rounded-3">
                    <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" form="checkoutForm">
                    <label class="form-check-label fw-semibold" for="cod">
                        <i class="fas fa-money-bill-wave me-2 text-success"></i>Cash on Delivery
                    </label>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" form="checkoutForm" class="btn btn-accent btn-modern btn-lg">
                        <i class="fas fa-lock me-2"></i>Place Order
                    </button>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-modern">
                        <i class="fas fa-arrow-left me-2"></i>Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-modern border-0 shadow-lg sticky-top" style="top: 20px;">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">
                    <i class="fas fa-receipt me-2"></i>Order Summary
                </h4>

                <div class="mb-4">
                    @foreach($cart as $item)
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <div class="d-flex gap-3">
                                <img src="{{ $item['image_url'] }}" width="50" height="50" class="rounded-3" alt="{{ $item['name'] }}">
                                <div>
                                    <p class="mb-0 fw-semibold">{{ $item['name'] }}</p>
                                    <small class="text-muted">Qty: {{ $item['quantity'] }}</small>
                                </div>
                            </div>
                            <span class="fw-semibold">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold">${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success fw-semibold">FREE</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fs-5 fw-bold">Total</span>
                        <span class="fs-4 fw-bold text-primary">${{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded-3" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-shield-alt fs-3 me-3"></i>
                        <div>
                            <p class="mb-0 fw-semibold">Secure Payment</p>
                            <small>Your information is protected</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
