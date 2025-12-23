@extends('layouts.app')

@section('title', 'Track Order')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-modern border-0 shadow-lg">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="fas fa-shipping-fast text-primary mb-3" style="font-size: 4rem;"></i>
                    <h2 class="fw-bold mb-2">Track Your Order</h2>
                    <p class="text-muted">Enter your order details to check status</p>
                </div>

                <form action="{{ route('track.order.submit') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="order_id" class="form-label fw-semibold">
                            <i class="fas fa-hashtag me-1"></i>Order ID *
                        </label>
                        <input type="text" name="order_id" id="order_id"
                               class="form-control form-control-lg @error('order_id') is-invalid @enderror"
                               value="{{ old('order_id') }}"
                               placeholder="Enter your order ID"
                               style="border-radius: 10px;" required>
                        @error('order_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>Found in your order confirmation email
                        </small>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">
                            <i class="fas fa-envelope me-1"></i>Email Address *
                        </label>
                        <input type="email" name="email" id="email"
                               class="form-control form-control-lg @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="Enter your email"
                               style="border-radius: 10px;" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary-modern btn-modern btn-lg">
                            <i class="fas fa-search me-2"></i>Track Order
                        </button>
                    </div>
                </form>

                <div class="alert alert-info mt-4 mb-0">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Tip:</strong> Use the email address you provided during checkout
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
