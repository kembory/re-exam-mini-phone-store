<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()->take(6)->get();
        $newArrivals = Product::active()->new()->take(4)->get();
        $bestsellers = Product::active()->bestseller()->take(4)->get();
        $trending = Product::active()->trending()->take(4)->get();
        $discountProducts = Product::active()->whereNotNull('discount_price')->take(4)->get();

        return view('shop.index', compact('featuredProducts', 'newArrivals', 'bestsellers', 'trending', 'discountProducts'));
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('product_id', '!=', $id)
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }

    public function modal($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('shop.modal', compact('product'));
    }
}
