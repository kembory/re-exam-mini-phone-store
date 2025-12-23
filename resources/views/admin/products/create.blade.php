@extends('layouts.app')

@section('title', 'Admin - Add Product')

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
        <li class="breadcrumb-item active">Add New Product</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-modern border-0 shadow-lg">
            <div class="card-header bg-white border-0 p-4">
                <h2 class="mb-0 fw-bold">
                    <i class="fas fa-plus-circle me-2 text-primary"></i>Add New Product
                </h2>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.products.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="form-label fw-bold">
                            <i class="fas fa-tag me-1"></i>Product Name *
                        </label>
                        <input type="text" name="name" id="name"
                               class="form-control form-control-lg @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="e.g., iPhone 15 Pro Max"
                               style="border-radius: 10px;" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">
                            <i class="fas fa-align-left me-1"></i>Description
                        </label>
                        <textarea name="description" id="description" rows="4"
                                  class="form-control form-control-lg @error('description') is-invalid @enderror"
                                  placeholder="Enter product description..."
                                  style="border-radius: 10px;">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="price" class="form-label fw-bold">
                                <i class="fas fa-dollar-sign me-1"></i>Price *
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text" style="border-radius: 10px 0 0 10px;">$</span>
                                <input type="number" name="price" id="price" step="0.01" min="0"
                                       class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price') }}"
                                       placeholder="0.00"
                                       style="border-radius: 0 10px 10px 0;" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="stock" class="form-label fw-bold">
                                <i class="fas fa-boxes me-1"></i>Stock Quantity *
                            </label>
                            <input type="number" name="stock" id="stock" min="0"
                                   class="form-control form-control-lg @error('stock') is-invalid @enderror"
                                   value="{{ old('stock') }}"
                                   placeholder="0"
                                   style="border-radius: 10px;" required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="image_url" class="form-label fw-bold">
                            <i class="fas fa-image me-1"></i>Image URL
                        </label>
                        <input type="text" name="image_url" id="image_url"
                               class="form-control form-control-lg @error('image_url') is-invalid @enderror"
                               value="{{ old('image_url') }}"
                               placeholder="https://example.com/image.jpg"
                               style="border-radius: 10px;">
                        @error('image_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>Enter the full URL of the product image
                        </small>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-bold">
                            <i class="fas fa-toggle-on me-1"></i>Status *
                        </label>
                        <select name="status" id="status"
                                class="form-select form-select-lg @error('status') is-invalid @enderror"
                                style="border-radius: 10px;" required>
                            <option value="ACTIVE" {{ old('status') == 'ACTIVE' ? 'selected' : '' }}>
                                <i class="fas fa-check-circle"></i> ACTIVE
                            </option>
                            <option value="INACTIVE" {{ old('status') == 'INACTIVE' ? 'selected' : '' }}>
                                <i class="fas fa-times-circle"></i> INACTIVE
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-modern btn-lg">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary-modern btn-modern btn-lg">
                            <i class="fas fa-save me-2"></i>Create Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
