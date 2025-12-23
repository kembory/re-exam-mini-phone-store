<div class="modal fade" id="productModal{{ $product->product_id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Quick View</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-5">
                        <img src="{{ $product->image_url }}" class="img-fluid rounded-3" alt="{{ $product->name }}">
                    </div>
                    <div class="col-md-7">
                        <span class="badge bg-primary rounded-pill mb-2">{{ $product->category->name ?? 'Uncategorized' }}</span>
                        <h3 class="fw-bold mb-3">{{ $product->name }}</h3>

                        <div class="mb-3">
                            @if($product->discount_price)
                                <span class="text-decoration-line-through text-muted fs-5 me-2">${{ number_format($product->price, 2) }}</span>
                                <span class="price-badge">${{ number_format($product->discount_price, 2) }}</span>
                                <span class="badge bg-danger ms-2">Save {{ $product->getDiscountPercentage() }}%</span>
                            @else
                                <span class="price-badge">${{ number_format($product->price, 2) }}</span>
                            @endif
                        </div>

                        <p class="text-muted mb-3">{{ $product->description }}</p>

                        <div class="mb-3 p-3 rounded-3" style="background: #f1f5f9;">
                            <p class="mb-2"><i class="fas fa-box text-primary me-2"></i><strong>Stock:</strong> {{ $product->stock }} units</p>
                            <p class="mb-0"><i class="fas fa-shipping-fast text-success me-2"></i><strong>Shipping:</strong> Free delivery</p>
                        </div>

                        <form action="{{ route('cart.add', $product->product_id) }}" method="POST">
                            @csrf
                            <div class="row g-2 mb-3">
                                <div class="col-4">
                                    <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}" style="border-radius: 10px;">
                                </div>
                                <div class="col-8">
                                    <button type="submit" class="btn btn-accent btn-modern w-100" @if($product->stock == 0) disabled @endif>
                                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="d-flex gap-2">
                            <form action="{{ route('wishlist.add', $product->product_id) }}" method="POST" class="flex-fill">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-modern w-100">
                                    <i class="fas fa-heart me-2"></i>Add to Wishlist
                                </button>
                            </form>
                            <a href="{{ route('product.detail', $product->product_id) }}" class="btn btn-outline-primary btn-modern">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
