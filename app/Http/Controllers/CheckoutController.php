<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use PDF;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email|max:100',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:255',
            'payment_method' => 'required|in:stripe,cod',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty');
        }

        // Calculate total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Store order data in session for later (Stripe or COD)
        session([
            'pending_order' => [
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'total_amount' => $total,
                'cart' => $cart,
            ],
        ]);

        // Stripe – go to Stripe payment page
        if ($request->payment_method === 'stripe') {
            return view('checkout.stripe', compact('total'));
        }

        // COD – create order immediately and redirect
        $order = $this->createOrder();

        return redirect()->route('order.confirm', $order->order_id)
            ->with('success', 'Order placed successfully');
    }

    public function stripePayment(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $pendingOrder = session('pending_order');

            if (!$pendingOrder) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order session expired. Please try again.',
                ]);
            }
            $paymentIntent = PaymentIntent::create([
                'amount' => $pendingOrder['total_amount'] * 100,
                'currency' => 'usd',
                'payment_method' => $request->payment_method_id,
                'payment_method_types' => ['card'],   // only card
                'confirm' => true,       // confirm now
                // remove BOTH automatic_payment_methods AND confirmation_method
            ]);




            if ($paymentIntent->status === 'succeeded') {
                $order = $this->createOrder(); // returns Order model

                return response()->json([
                    'success' => true,
                    'order_id' => $order->order_id,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Payment failed',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Create order + items from pending_order session.
     * Returns Order model (no redirect).
     */
    private function createOrder()
    {
        $pendingOrder = session('pending_order');

        // Safety check
        if (!$pendingOrder || empty($pendingOrder['cart'])) {
            abort(400, 'No pending order data');
        }

        $cart = $pendingOrder['cart'];

        // Create order record
        $order = Order::create([
            'customer_name' => $pendingOrder['customer_name'],
            'customer_email' => $pendingOrder['customer_email'],
            'customer_phone' => $pendingOrder['customer_phone'],
            'shipping_address' => $pendingOrder['shipping_address'],
            'total_amount' => $pendingOrder['total_amount'],
        ]);

        // Create order items and update stock
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->order_id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);

            $product = Product::find($productId);
            if ($product) {
                $product->stock -= $item['quantity'];
                $product->save();
            }
        }

        // Clear cart and pending order
        session()->forget(['cart', 'pending_order']);

        return $order;
    }

    public function confirm($orderId)
    {
        $order = Order::with('orderItems.product')->findOrFail($orderId);

        return view('checkout.confirm', compact('order'));
    }

    public function invoice($orderId)
    {
        $order = Order::with('orderItems.product')->findOrFail($orderId);

        $pdf = PDF::loadView('invoice.template', compact('order'));

        return $pdf->download('invoice-' . $order->order_id . '.pdf');
    }
}
