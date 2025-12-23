@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="display-6 fw-bold">
            <i class="fas fa-heart me-2 text-danger"></i>My Wishlist
        </h1>
    </div>
</div>

@if($wishlists->count() > 0)
    <div class="row g-4">
        @foreach($wishlists as $wishlist)
            <div class="col-lg-3 col-md-6">
                <div class="card card-modern h-100">
                    <div class="position-relative overflow-hidden">
                        <img src="{{ $wishlist->product->image_url }}" class="card-img-top product-img" alt="{{ $wishlist->product->name }}">

                        <form action="{{ route('wishlist.remove', $wishlist->product->product_id) }}" method="POST" class="position-absolute top-0 end-0 m-3">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm rounded-circle" style="width: 35px; height: 35px;">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title fw-bold mb-2">{{ $wishlist->product->name }}</h6>
                        <p class="card-text text-muted small flex-grow-1">{{ Str::limit($wishlist->product->description, 60) }}</p>
                        <div class="mb-3">
                            @if($wishlist->product->discount_price)
                                <span class="text-decoration-line-through text-muted me-2">${{ number_format($wishlist->product->price, 2) }}</span>
                                <span class="fw-bold text-danger fs-5">${{ number_format($wishlist->product->discount_price, 2) }}</span>
                            @else
                                <span class="fw-bold text-primary fs-5">${{ number_format($wishlist->product->price, 2) }}</span>
                            @endif
                        </div>
                        <div class="d-grid">
                            <form action="{{ route('cart.add', $wishlist->product->product_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-accent btn-modern w-100" @if($wishlist->product->stock == 0) disabled @endif>
                                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="card card-modern border-0 shadow-sm text-center p-5">
        <i class="fas fa-heart-broken text-muted mb-4" style="font-size: 5rem; opacity: 0.3;"></i>
        <h3 class="mb-3">Your wishlist is empty</h3>
        <p class="text-muted mb-4">Save your favorite items for later!</p>
        <a href="{{ route('shop') }}" class="btn btn-primary-modern btn-modern btn-lg">
            <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
        </a>
    </div>
@endif
@endsection
