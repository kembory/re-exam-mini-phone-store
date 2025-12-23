<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'subject' => 'required|string|max:200',
            'message' => 'required|string'
        ]);

        // Here you would typically send email or save to database

        return redirect()->back()->with('success', 'Thank you for contacting us. We will get back to you soon!');
    }

    public function trackOrder()
    {
        return view('pages.track-order');
    }

    public function trackOrderSubmit(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
            'email' => 'required|email'
        ]);

        $order = Order::where('order_id', $request->order_id)
            ->where('customer_email', $request->email)
            ->with('orderItems.product')
            ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Order not found. Please check your order ID and email.');
        }

        return view('pages.order-status', compact('order'));
    }
}
