@php
    use App\Models\Product;
@endphp

@extends('layouts.app')

@section('title', 'Admin - Products')

@section('content')
<style>
    .admin-header {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: white;
        padding: 2rem;
        border-radius: 16px;
        margin-bottom: 2rem;
    }
    .stats-card {
        border-radius: 16px;
        border: none;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
    }
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .table-modern {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .action-btn {
        width: 40px;
        height: 40px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.3s ease;
        margin: 0 2px;
    }
    .action-btn:hover {
        transform: translateY(-2px);
    }
</style>

<div class="admin-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="mb-2 fw-bold">
                <i class="fas fa-boxes-stacked me-2"></i>Product Management
            </h1>
            <p class="mb-0 opacity-75">Manage your phone inventory</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-light btn-lg">
                <i class="fas fa-plus-circle me-2"></i>Add New Product
            </a>
            <button class="btn btn-outline-light btn-lg" data-bs-toggle="modal" data-bs-target="#bulkModal">
                <i class="fas fa-layer-group me-2"></i>Bulk Actions
            </button>
        </div>
    </div>
</div>

{{-- Stats --}}
<div class="row g-4 mb-4">
    <div class="col-xl-2 col-lg-3 col-md-6">
        <div class="card stats-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">TOTAL PRODUCTS</p>
                    <h3 class="fw-bold mb-0">{{ Product::count() }}</h3>
                </div>
                <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                    <i class="fas fa-boxes-stacked text-primary fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-3 col-md-6">
        <div class="card stats-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">ACTIVE</p>
                    <h3 class="fw-bold mb-0 text-success">{{ Product::active()->count() }}</h3>
                </div>
                <div class="rounded-circle bg-success bg-opacity-10 p-3">
                    <i class="fas fa-check-circle text-success fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-3 col-md-6">
        <div class="card stats-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">LOW STOCK</p>
                    <h3 class="fw-bold mb-0 text-warning">{{ Product::where('stock','<',10)->count() }}</h3>
                </div>
                <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                    <i class="fas fa-exclamation-triangle text-warning fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-3 col-md-6">
        <div class="card stats-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">NEW ARRIVALS</p>
                    <h3 class="fw-bold mb-0 text-info">{{ Product::new()->count() }}</h3>
                </div>
                <div class="rounded-circle bg-info bg-opacity-10 p-3">
                    <i class="fas fa-star text-info fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-3 col-md-6">
        <div class="card stats-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">BESTSELLERS</p>
                    <h3 class="fw-bold mb-0 text-warning">{{ Product::bestseller()->count() }}</h3>
                </div>
                <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                    <i class="fas fa-crown text-warning fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-3 col-md-6">
        <div class="card stats-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">TRENDING</p>
                    <h3 class="fw-bold mb-0 text-danger">{{ Product::trending()->count() }}</h3>
                </div>
                <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                    <i class="fas fa-fire text-danger fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Search / filter --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('admin.products.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text"
                       name="search"
                       class="form-control form-control-lg"
                       placeholder="Search products by name..."
                       value="{{ request('search') }}"
                       style="border-radius: 10px;">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-lg" style="border-radius: 10px;">
                    <option value="">All Status</option>
                    <option value="ACTIVE"   {{ request('status') === 'ACTIVE'   ? 'selected' : '' }}>Active</option>
                    <option value="INACTIVE" {{ request('status') === 'INACTIVE' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary-modern btn-modern flex-fill">
                    <i class="fas fa-search me-2"></i>Filter
                </button>
                @if(request()->hasAny(['search','status']))
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Products table --}}
<div class="card table-modern">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th class="px-4 py-3">
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Tags</th>
                    <th class="text-center">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="px-4">
                            <input type="checkbox"
                                   class="product-checkbox"
                                   value="{{ $product->product_id }}">
                        </td>
                        <td>
                            <img src="{{ $product->image_url }}"
                                 width="60" height="60"
                                 class="rounded-3"
                                 style="object-fit: cover;"
                                 alt="{{ $product->name }}"
                                 onerror="this.src='https://via.placeholder.com/60x60?text=No+Image'">
                        </td>
                        <td>
                            <div>
                                <p class="mb-0 fw-semibold">{{ $product->name }}</p>
                                <small class="text-muted">{{ Str::limit($product->description,40) }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </span>
                        </td>
                        <td>
                            @if($product->discount_price)
                                <span class="text-decoration-line-through text-muted small">
                                    ${{ number_format($product->price,2) }}
                                </span><br>
                                <span class="fw-bold text-danger">
                                    ${{ number_format($product->discount_price,2) }}
                                </span>
                                <span class="badge bg-danger ms-1">
                                    -{{ $product->getDiscountPercentage() }}%
                                </span>
                            @else
                                <span class="fw-bold text-primary">
                                    ${{ number_format($product->price,2) }}
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($product->stock == 0)
                                <span class="badge bg-danger rounded-pill px-3">
                                    <i class="fas fa-times me-1"></i>{{ $product->stock }}
                                </span>
                            @elseif($product->stock < 10)
                                <span class="badge bg-warning text-dark rounded-pill px-3">
                                    <i class="fas fa-exclamation-triangle me-1"></i>{{ $product->stock }}
                                </span>
                            @else
                                <span class="badge bg-success rounded-pill px-3">
                                    {{ $product->stock }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $product->status === 'ACTIVE' ? 'success' : 'secondary' }} rounded-pill px-3">
                                <i class="fas fa-circle me-1" style="font-size: .5rem;"></i>{{ $product->status }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @if($product->is_new)
                                    <span class="badge bg-info rounded-pill px-2 py-1 small">New</span>
                                @endif
                                @if($product->is_bestseller)
                                    <span class="badge bg-warning text-dark rounded-pill px-2 py-1 small">Bestseller</span>
                                @endif
                                @if($product->is_trending)
                                    <span class="badge bg-danger rounded-pill px-2 py-1 small">Trending</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.products.show',$product->product_id) }}"
                                   class="btn btn-sm btn-info action-btn" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.products.edit',$product->product_id) }}"
                                   class="btn btn-sm btn-primary action-btn" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy',$product->product_id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-danger action-btn"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="fas fa-boxes-stacked text-muted mb-3"
                               style="font-size: 4rem; opacity: .5;"></i>
                            <h5 class="text-muted">No products found</h5>
                            <p class="text-muted">Try adjusting your search or filters.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($products->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $products->appends(request()->query())->links() }}
    </div>
@endif

{{-- Bulk actions modal --}}
<div class="modal fade" id="bulkModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bulk Actions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.products.bulk') }}" method="POST" id="bulkForm">
                @csrf
                <div class="modal-body">
                    <p>Select an action for selected products:</p>
                    <div class="d-grid gap-2">
                        <button type="submit" name="action" value="active" class="btn btn-success">
                            <i class="fas fa-check-circle me-2"></i>Activate Selected
                        </button>
                        <button type="submit" name="action" value="inactive" class="btn btn-warning">
                            <i class="fas fa-pause-circle me-2"></i>Deactivate Selected
                        </button>
                        <button type="submit" name="action" value="delete" class="btn btn-danger"
                                onclick="return confirm('Delete selected products?')">
                            <i class="fas fa-trash me-2"></i>Delete Selected
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const selectAll = document.getElementById('selectAll');
    const bulkForm  = document.getElementById('bulkForm');

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('.product-checkbox').forEach(cb => {
                cb.checked = this.checked;
            });
        });
    }

    if (bulkForm) {
        bulkForm.addEventListener('submit', function (e) {
            const checked = Array.from(document.querySelectorAll('.product-checkbox:checked'));
            if (checked.length === 0) {
                e.preventDefault();
                alert('Please select at least one product.');
                return;
            }

            // remove previous hidden inputs
            bulkForm.querySelectorAll('input[name="product_ids[]"]').forEach(el => el.remove());

            // add hidden inputs for selected IDs
            checked.forEach(cb => {
                const input = document.createElement('input');
                input.type  = 'hidden';
                input.name  = 'product_ids[]';
                input.value = cb.value;
                bulkForm.appendChild(input);
            });
        });
    }
</script>
@endsection
