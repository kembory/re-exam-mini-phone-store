<div class="card card-modern h-100">
    <div class="position-relative overflow-hidden">
        @if($product->getDiscountPercentage() > 0)
            <span class="discount-badge">-{{ $product->getDiscountPercentage() }}%</span>
        @endif

        <form action="{{ route('wishlist.add', $product->product_id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="wishlist-btn">
                <i class="fas fa-heart"></i>
            </button>
        </form>

        <img src="{{ $product->image_url }}" class="card-img-top product-img" alt="{{ $product->name }}"
             style="cursor: pointer;"
             data-bs-toggle="modal"
             data-bs-target="#productModal{{ $product->product_id }}">

        @if($product->stock > 0)
            <span class="position-absolute bottom-0 start-0 m-3 stock-badge">
                <i class="fas fa-check me-1"></i>In Stock
            </span>
        @else
            <span class="position-absolute bottom-0 start-0 m-3 badge bg-danger">
                <i class="fas fa-times me-1"></i>Out of Stock
            </span>
        @endif
    </div>
    <div class="card-body d-flex flex-column">
        <h6 class="card-title fw-bold mb-2">{{ $product->name }}</h6>
        <p class="card-text text-muted small flex-grow-1">{{ Str::limit($product->description, 60) }}</p>
        <div class="mb-3">
            @if($product->discount_price)
                <span class="text-decoration-line-through text-muted me-2">${{ number_format($product->price, 2) }}</span>
                <span class="fw-bold text-danger fs-5">${{ number_format($product->discount_price, 2) }}</span>
            @else
                <span class="fw-bold text-primary fs-5">${{ number_format($product->price, 2) }}</span>
            @endif
        </div>
        <div class="d-grid gap-2">
            <a href="{{ route('product.detail', $product->product_id) }}" class="btn btn-outline-primary btn-sm btn-modern">
                <i class="fas fa-eye me-1"></i>View Details
            </a>
            <form action="{{ route('cart.add', $product->product_id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-accent btn-sm btn-modern w-100" @if($product->stock == 0) disabled @endif>
                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Product Quick View Modal -->
@include('shop.modal', ['product' => $product])
