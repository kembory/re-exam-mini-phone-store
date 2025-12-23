@extends('layouts.app')

@section('title', $product->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active">{{ $product->name }}</li>
    </ol>
</nav>

<div class="row g-5">
    <div class="col-lg-6">
        <div class="card card-modern border-0 shadow-lg">
            <img src="{{ $product->image_url }}" class="card-img" alt="{{ $product->name }}" style="border-radius: 16px;">
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-modern border-0 shadow-lg p-4">
            <span class="badge bg-primary rounded-pill mb-3" style="width: fit-content;">
                {{ $product->status }}
            </span>
            <h1 class="display-5 fw-bold mb-3">{{ $product->name }}</h1>

            <div class="mb-4">
                <span class="price-badge fs-2">${{ number_format($product->price, 2) }}</span>
            </div>

            <div class="mb-4 p-3 rounded-3" style="background: #f1f5f9;">
                <p class="mb-2"><i class="fas fa-box text-primary me-2"></i><strong>Stock:</strong> {{ $product->stock }} units available</p>
                <p class="mb-0"><i class="fas fa-shipping-fast text-success me-2"></i><strong>Shipping:</strong> Free delivery</p>
            </div>

            <h5 class="fw-bold mb-3">Description</h5>
            <p class="text-muted mb-4">{{ $product->description }}</p>

            <form action="{{ route('cart.add', $product->product_id) }}" method="POST">
                @csrf
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="quantity" class="form-label fw-bold">Quantity:</label>
                        <input type="number" name="quantity" id="quantity" class="form-control form-control-lg" value="1" min="1" max="{{ $product->stock }}" style="border-radius: 10px;">
                    </div>
                </div>

                <div class="d-grid gap-3 d-md-flex">
                    <button type="submit" class="btn btn-accent btn-modern btn-lg flex-fill" @if($product->stock == 0) disabled @endif>
                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-modern btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
