@extends('layouts.app')

@section('title', 'Shop')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="display-6 fw-bold">
            <i class="fas fa-store me-2"></i>Shop All Products
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Shop</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row g-4">
    <!-- Sidebar Filters -->
    <div class="col-lg-3">
        <div class="card card-modern border-0 shadow-sm sticky-top" style="top: 20px;">
            <div class="card-body">
                <h5 class="fw-bold mb-4">
                    <i class="fas fa-filter me-2"></i>Filters
                </h5>

                <form action="{{ route('shop') }}" method="GET">
                    <!-- Category Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Category</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="category" id="all" value="" {{ !request('category') ? 'checked' : '' }}>
                            <label class="form-check-label" for="all">
                                All Categories
                            </label>
                        </div>
                        @foreach($categories as $category)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="category" id="cat{{ $category->id }}"
                                       value="{{ $category->id }}" {{ request('category') == $category->id ? 'checked' : '' }}>
                                <label class="form-check-label" for="cat{{ $category->id }}">
                                    {{ $category->name }} <span class="text-muted">({{ $category->products_count }})</span>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <!-- Price Range Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Price Range</h6>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control" placeholder="Min"
                                       value="{{ request('min_price') }}" style="border-radius: 10px;">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control" placeholder="Max"
                                       value="{{ request('max_price') }}" style="border-radius: 10px;">
                            </div>
                        </div>
                    </div>

                    <!-- Sort Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Sort By</h6>
                        <select name="sort" class="form-select" style="border-radius: 10px;">
                            <option value="">Latest</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name: A to Z</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary-modern btn-modern">
                            <i class="fas fa-search me-2"></i>Apply Filters
                        </button>
                        <a href="{{ route('shop') }}" class="btn btn-outline-secondary btn-modern">
                            <i class="fas fa-redo me-2"></i>Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="text-muted mb-0">Showing {{ $products->count() }} of {{ $products->total() }} products</p>
        </div>

        @if($products->count() > 0)
            <div class="row g-4 mb-4">
                @foreach($products as $product)
                    <div class="col-lg-4 col-md-6">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @else
            <div class="card card-modern border-0 shadow-sm text-center p-5">
                <i class="fas fa-box-open text-muted mb-3" style="font-size: 5rem; opacity: 0.3;"></i>
                <h4>No products found</h4>
                <p class="text-muted">Try adjusting your filters</p>
            </div>
        @endif
    </div>
</div>
@endsection
