@extends('layouts.app')

@section('title', 'Order Confirmation')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-modern border-0 shadow-lg text-center p-5">
            <div class="mb-4">
                <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 100px; height: 100px;">
                    <i class="fas fa-check text-white" style="font-size: 3rem;"></i>
                </div>
                <h1 class="display-5 fw-bold text-success mb-3">Order Placed Successfully!</h1>
                <p class="lead text-muted">Thank you for your purchase</p>
            </div>

            <div class="card bg-light border-0 mb-4 p-4 rounded-4">
                <div class="row g-3 text-start">
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">ORDER ID</p>
                        <p class="mb-0 fw-bold fs-4 text-primary">#{{ str_pad($order->order_id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">TOTAL AMOUNT</p>
                        <p class="mb-0 fw-bold fs-4">${{ number_format($order->total_amount, 2) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">CUSTOMER NAME</p>
                        <p class="mb-0 fw-semibold">{{ $order->customer_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">EMAIL</p>
                        <p class="mb-0 fw-semibold">{{ $order->customer_email }}</p>
                    </div>
                    <div class="col-12">
                        <p class="mb-1 text-muted small">SHIPPING ADDRESS</p>
                        <p class="mb-0 fw-semibold">{{ $order->shipping_address }}</p>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-3 text-start">
                <i class="fas fa-box me-2"></i>Order Items
            </h5>
            <div class="table-responsive mb-4">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->product->name }}</td>
                                <td class="text-center">
                                    <span class="badge bg-primary rounded-pill">{{ $item->quantity }}</span>
                                </td>
                                <td class="text-end">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end fw-bold">${{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                <a href="{{ route('invoice', $order->order_id) }}" class="btn btn-primary-modern btn-modern btn-lg" target="_blank">
                    <i class="fas fa-download me-2"></i>Download Invoice
                </a>
                <a href="{{ route('home') }}" class="btn btn-outline-primary btn-modern btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                </a>
            </div>

            <div class="alert alert-info mt-4">
                <i class="fas fa-envelope me-2"></i>
                A confirmation email has been sent to <strong>{{ $order->customer_email }}</strong>
            </div>
        </div>
    </div>
</div>
@endsection
