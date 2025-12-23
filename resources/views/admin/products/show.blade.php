@extends('layouts.app')

@section('title', 'Admin - View Product')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="fw-bold mb-3">{{ $product->name }}</h1>
        <p class="text-muted mb-1">ID: #{{ $product->product_id }}</p>
        <p class="text-muted mb-1">
            Category: {{ $product->category->name ?? 'Uncategorized' }}
        </p>
        <p class="text-muted mb-3">
            Status:
            <span class="badge bg-{{ $product->status === 'ACTIVE' ? 'success' : 'secondary' }}">
                {{ $product->status }}
            </span>
        </p>

        <p>{{ $product->description }}</p>

        <p class="mt-3">
            @if($product->discount_price)
                <span class="text-decoration-line-through text-muted">
                    ${{ number_format($product->price, 2) }}
                </span>
                <span class="fw-bold text-danger fs-4 ms-2">
                    ${{ number_format($product->discount_price, 2) }}
                </span>
            @else
                <span class="fw-bold text-primary fs-4">
                    ${{ number_format($product->price, 2) }}
                </span>
            @endif
        </p>

        <p class="mt-2">
            Stock:
            <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }}">
                {{ $product->stock }}
            </span>
        </p>

        <div class="mt-4">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to list
            </a>
            <a href="{{ route('admin.products.edit', $product->product_id) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-modern">
            <img src="{{ $product->image_url }}"
                 class="card-img-top"
                 alt="{{ $product->name }}"
                 onerror="this.src='">
        </div>
    </div>
</div>
@endsection
