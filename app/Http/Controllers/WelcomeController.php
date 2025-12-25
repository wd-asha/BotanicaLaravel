<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Post;

class WelcomeController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $posts = Post::all()->sortByDesc('created_at');
        $favorites = Wishlist::all();
        $totalFavorites = Wishlist::count();
        $categories = Category::all();

        return view('welcome', compact('products', 'posts', 'favorites', 'totalFavorites', 'categories'));
    }

    public function tracking()
    {
        $totalFavorites = Wishlist::count();
        $categories = Category::all();
        return view('tracking', compact('totalFavorites', 'categories'));
    }

    public function stores()
    {
        $totalFavorites = Wishlist::count();
        $categories = Category::all();
        return view('stores', compact('totalFavorites', 'categories'));
    }

    public function faq()
    {
        $totalFavorites = Wishlist::count();
        $categories = Category::all();
        return view('faq', compact('totalFavorites', 'categories'));
    }

    public function testimonial()
    {
        $totalFavorites = Wishlist::count();
        $categories = Category::all();
        return view('testimonial', compact('totalFavorites', 'categories'));
    }
}
