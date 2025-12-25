<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        $favorites = Wishlist::all();
        $totalFavorites = Wishlist::count();
        $categories = Category::all();
        return view('posts.index', compact('posts', 'favorites', 'totalFavorites', 'categories'));
    }

    public function post($id)
    {
        $post = Post::find($id);
        $favorites = Wishlist::all();
        $totalFavorites = Wishlist::count();
        $categories = Category::all();
        return view('posts.post', compact('post', 'favorites', 'totalFavorites', 'categories'));
    }
}
