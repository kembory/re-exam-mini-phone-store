<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\ProductController;

// Public Pages
Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/shop', [CatalogController::class, 'index'])->name('shop');
Route::get('/products/{id}', [ShopController::class, 'show'])->name('product.detail');
Route::get('/product-modal/{id}', [ShopController::class, 'modal'])->name('product.modal');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Wishlist Routes
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
Route::post('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');

// Checkout Routes
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/stripe/payment', [CheckoutController::class, 'stripePayment'])->name('stripe.payment');
Route::get('/order/confirm/{order}', [CheckoutController::class, 'confirm'])->name('order.confirm');
Route::get('/invoice/{order}', [CheckoutController::class, 'invoice'])->name('invoice');

// Static Pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/track-order', [PageController::class, 'trackOrder'])->name('track.order');
Route::post('/track-order', [PageController::class, 'trackOrderSubmit'])->name('track.order.submit');

// Admin Routes

Route::prefix('admin')->name('admin.')->group(function () {
    // custom bulk route (must be BEFORE resource)
    Route::post('products/bulk', [ProductController::class, 'bulkAction'])
        ->name('products.bulk');

    // resource routes
    Route::resource('products', ProductController::class);
});
