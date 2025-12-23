<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->order_id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 30px;
            text-align: center;
            margin-bottom: 30px;
        }
        .company-name {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .info-section {
            margin-bottom: 30px;
        }
        .info-box {
            width: 48%;
            display: inline-block;
            vertical-align: top;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .info-box h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #6366f1;
        }
        .info-box p {
            margin: 5px 0;
            line-height: 1.6;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #6366f1;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        tr:last-child td {
            border-bottom: none;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            background: #f8f9fa;
            font-weight: bold;
            font-size: 14px;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #6366f1;
            text-align: center;
            color: #6b7280;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            background: #10b981;
            color: white;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">📱 Phone MiniShop</div>
        <div>Your Trusted Phone Store</div>
    </div>

    <div class="invoice-title">INVOICE #{{ str_pad($order->order_id, 6, '0', STR_PAD_LEFT) }}</div>

    <div class="info-section">
        <div class="info-box">
            <h3>📋 Order Information</h3>
            <p><strong>Order ID:</strong> {{ $order->order_id }}</p>
            <p><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y') }}</p>
            <p><strong>Status:</strong> <span class="badge">COMPLETED</span></p>
        </div>

        <div class="info-box" style="float: right;">
            <h3>👤 Customer Information</h3>
            <p><strong>Name:</strong> {{ $order->customer_name }}</p>
            <p><strong>Email:</strong> {{ $order->customer_email }}</p>
            <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
        </div>
    </div>

    <div style="clear: both;"></div>

    <div class="info-section">
        <div class="info-box" style="width: 100%;">
            <h3>📍 Shipping Address</h3>
            <p>{{ $order->shipping_address }}</p>
        </div>
    </div>

    <h3 style="color: #6366f1; margin-top: 30px;">📦 Order Items</h3>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th class="text-right">Quantity</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">${{ number_format($item->unit_price, 2) }}</td>
                <td class="text-right">${{ number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" class="text-right">SUBTOTAL:</td>
                <td class="text-right">${{ number_format($order->total_amount, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="3" class="text-right">SHIPPING:</td>
                <td class="text-right">FREE</td>
            </tr>
            <tr class="total-row" style="background: #6366f1; color: white;">
                <td colspan="3" class="text-right" style="font-size: 16px;">TOTAL:</td>
                <td class="text-right" style="font-size: 16px;">${{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Thank you for your purchase!</strong></p>
        <p>Phone MiniShop | 123 Street, Phnom Penh, Cambodia</p>
        <p>Phone: +855 12 345 678 | Email: info@phoneminishop.com</p>
        <p style="margin-top: 10px; font-size: 10px;">This is a computer-generated invoice and does not require a signature.</p>
    </div>
</body>
</html>
