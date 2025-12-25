<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CartController;

Route::get('/', ['App\Http\Controllers\WelcomeController', 'index'])->name('welcome');
Route::get('tracking', ['App\Http\Controllers\WelcomeController', 'tracking'])->name('tracking');
Route::get('stores', ['App\Http\Controllers\WelcomeController', 'stores'])->name('stores');
Route::get('faq', ['App\Http\Controllers\WelcomeController', 'faq'])->name('faq');
Route::get('testimonial', ['App\Http\Controllers\WelcomeController', 'testimonial'])->name('testimonial');
Route::get('shop', ['App\Http\Controllers\ShopController', 'index'])->name('shop');
Route::get('favorites/{id}', ['App\Http\Controllers\FavoriteController', 'favorite'])->name('favorite');
Route::get('favorites', ['App\Http\Controllers\FavoriteController', 'index'])->name('favorites');

/* Cart */
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout');


Route::post('/order', [CheckoutController::class, 'store'])->name('order.store')->name('order.store');
Route::get('favorites/destroy/{id}', ['App\Http\Controllers\FavoriteController', 'destroy'])->name('favorites.destroy');

Route::get('dashboard', ['App\Http\Controllers\DashboardController', 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::post('updateAddress', ['App\Http\Controllers\DashboardController', 'updateAddress'])->middleware(['auth', 'verified'])->name('updateAddress');
Route::post('updateProfile', ['App\Http\Controllers\DashboardController', 'updateProfile'])->name('updateProfile')->middleware('auth');
Route::patch('orders/{order}/cancel', ['App\Http\Controllers\DashboardController', 'cancelOrder'])->middleware(['auth', 'verified'])->name('orders.cancel');

Route::post('search', ['App\Http\Controllers\SearchController', 'search'])->name('search.ajax');
Route::get('/cart/count', function () {
    $cart = session()->get('cart', []);
    $count = array_sum(array_column($cart, 'quantity'));

    return response()->json([
        'count' => $count
    ]);
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('product/{id}', [ProductController::class, 'index'])->name('product');
Route::get('posts', [PostController::class, 'index'])->name('posts');
Route::get('post/{id}', [PostController::class, 'post'])->name('post');
