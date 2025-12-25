<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Wishlist;

class ShopController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $wishlists = Wishlist::all();
        $totalFavorites = Wishlist::count();
        $totalProducts = Product::count();
        $categories = Category::withCount('products')->get();
        $favorites = auth()->check()
            ? auth()->user()->favorites()->pluck('product_id')->toArray()
            : [];
        return view('shop', compact('products', 'categories', 'totalProducts', 'favorites', 'totalFavorites', 'wishlists'));
    }
}
