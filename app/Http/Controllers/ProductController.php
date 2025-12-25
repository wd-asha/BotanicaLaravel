<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index($id)
    {
        $product = Product::find($id);
        $favorites = Wishlist::all();
        $totalFavorites = Wishlist::count();
        $categories = Category::all();
        return view('product', compact('product', 'favorites', 'totalFavorites', 'categories'));
    }
}
