<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));

        $products = $query->latest()->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'is_new' => $request->boolean('is_new'),
            'is_bestseller' => $request->boolean('is_bestseller'),
            'is_trending' => $request->boolean('is_trending'),
        ]);

        $request->validate([
            'category_id'    => 'nullable|exists:categories,id',
            'name'           => 'required|string|max:100',
            'description'    => 'nullable|string|max:500',
            'price'          => 'required|numeric|min:0.01',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock'          => 'required|integer|min:0',
            'image_url'      => 'nullable|url|max:255',
            'status'         => 'required|in:ACTIVE,INACTIVE',
            'is_new'         => 'boolean',
            'is_bestseller'  => 'boolean',
            'is_trending'    => 'boolean',
        ]);

        Product::create($request->all());

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::with('category', 'orderItems.order')->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product    = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->merge([
            'is_new' => $request->boolean('is_new'),
            'is_bestseller' => $request->boolean('is_bestseller'),
            'is_trending' => $request->boolean('is_trending'),
        ]);

        $request->validate([
            'category_id'    => 'nullable|exists:categories,id',
            'name'           => 'required|string|max:100',
            'description'    => 'nullable|string|max:500',
            'price'          => 'required|numeric|min:0.01',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock'          => 'required|integer|min:0',
            'image_url'      => 'nullable|url|max:10000',
            'status'         => 'required|in:ACTIVE,INACTIVE',
            'is_new'         => 'boolean',
            'is_bestseller'  => 'boolean',
            'is_trending'    => 'boolean',
        ]);

        $product->update($request->all());

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Optional: prevent deleting if already ordered
        if ($product->orderItems()->exists()) {
            return back()->with('error', 'Cannot delete a product that has orders.');
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    /**
     * Bulk actions: activate / deactivate / delete.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'product_ids' => 'required|array',
            'action'      => 'required|in:delete,active,inactive',
        ]);

        $products = Product::whereIn('product_id', $request->product_ids);

        switch ($request->action) {
            case 'delete':
                $products->delete();
                $message = 'Selected products deleted successfully!';
                break;
            case 'active':
                $products->update(['status' => 'ACTIVE']);
                $message = 'Selected products activated successfully!';
                break;
            case 'inactive':
                $products->update(['status' => 'INACTIVE']);
                $message = 'Selected products deactivated successfully!';
                break;
        }

        return redirect()->route('admin.products.index')
            ->with('success', $message);
    }
}
