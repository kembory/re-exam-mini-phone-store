@extends('layouts.app')

@section('title', 'Order Status')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-modern border-0 shadow-lg">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center mb-3"
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-check text-white" style="font-size: 2.5rem;"></i>
                    </div>
                    <h2 class="fw-bold mb-2">Order #{{ str_pad($order->order_id, 6, '0', STR_PAD_LEFT) }}</h2>
                    <span class="badge bg-success rounded-pill px-3 py-2">Order Completed</span>
                </div>

                <!-- Order Timeline -->
                <div class="mb-5">
                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-circle bg-success d-flex align-items-center justify-content-center me-3"
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">Order Placed</h6>
                            <p class="text-muted mb-0">{{ $order->created_at->format('F d, Y - h:i A') }}</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-circle bg-success d-flex align-items-center justify-content-center me-3"
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">Payment Confirmed</h6>
                            <p class="text-muted mb-0">{{ $order->created_at->addMinutes(5)->format('F d, Y - h:i A') }}</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3"
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-box text-white"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">Processing</h6>
                            <p class="text-muted mb-0">Your order is being prepared</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-3"
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-shipping-fast text-white"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">Out for Delivery</h6>
                            <p class="text-muted mb-0">Estimated delivery in 2-3 days</p>
                        </div>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="card bg-light border-0 mb-4 p-4 rounded-4">
                    <h5 class="fw-bold mb-3">Customer Information</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">CUSTOMER NAME</p>
                            <p class="mb-0 fw-semibold">{{ $order->customer_name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">EMAIL</p>
                            <p class="mb-0 fw-semibold">{{ $order->customer_email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">PHONE</p>
                            <p class="mb-0 fw-semibold">{{ $order->customer_phone }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">TOTAL AMOUNT</p>
                            <p class="mb-0 fw-semibold text-primary">${{ number_format($order->total_amount, 2) }}</p>
                        </div>
                        <div class="col-12">
                            <p class="mb-1 text-muted small">SHIPPING ADDRESS</p>
                            <p class="mb-0 fw-semibold">{{ $order->shipping_address }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <h5 class="fw-bold mb-3">Order Items</h5>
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
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $item->product->image_url }}" width="50" height="50" class="rounded-3 me-3" alt="{{ $item->product->name }}">
                                            <span class="fw-semibold">{{ $item->product->name }}</span>
                                        </div>
                                    </td>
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
                    <a href="{{ route('invoice', $order->order_id) }}" class="btn btn-primary-modern btn-modern" target="_blank">
                        <i class="fas fa-download me-2"></i>Download Invoice
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-primary btn-modern">
                        <i class="fas fa-home me-2"></i>Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
