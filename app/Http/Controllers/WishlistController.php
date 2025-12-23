<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    private function getSessionId()
    {
        if (!session()->has('wishlist_session_id')) {
            session(['wishlist_session_id' => uniqid('wishlist_', true)]);
        }
        return session('wishlist_session_id');
    }

    public function index()
    {
        $sessionId = $this->getSessionId();
        $wishlists = Wishlist::where('session_id', $sessionId)
            ->with('product')
            ->get();

        return view('wishlist.index', compact('wishlists'));
    }

    public function add($id)
    {
        $product = Product::findOrFail($id);
        $sessionId = $this->getSessionId();

        $exists = Wishlist::where('session_id', $sessionId)
            ->where('product_id', $id)
            ->exists();

        if (!$exists) {
            Wishlist::create([
                'session_id' => $sessionId,
                'product_id' => $id
            ]);
            return redirect()->back()->with('success', 'Product added to wishlist');
        }

        return redirect()->back()->with('info', 'Product already in wishlist');
    }

    public function remove($id)
    {
        $sessionId = $this->getSessionId();

        Wishlist::where('session_id', $sessionId)
            ->where('product_id', $id)
            ->delete();

        return redirect()->back()->with('success', 'Product removed from wishlist');
    }
}
