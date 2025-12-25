<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Category;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Wishlist::all();
        $totalFavorites = Wishlist::count();
        $products = Product::all();
        $categories = Category::all();
        return view('favorites', compact('categories', 'products', 'favorites', 'totalFavorites'));
    }


    /* ----------------------- */
    /* Add product in wishlist */
    /* ----------------------- */
    public function favorite($id)
    {
        /* preparing the data */
        $data = array();
        $data['user_id'] = Auth::user()->id;
        $data['product_id'] = $id;
        $data['created_at'] = Carbon::now();
        $data['updated_at'] = Carbon::now();
        /* add product in wishlist */
        Wishlist::insert($data);
        $notification = array(
            'message' => 'Товар добавлен в избранное',
            'alert-type' => 'success'
        );
        return Redirect()->back()->with($notification);
    }
    /* end add product in wishlist */


    /* ---------------------------- */
    /* Delete product from wishlist */
    /* ---------------------------- */
    public function destroy($id)
    {
        Wishlist::find($id)->delete();
        $notification = array(
            'message' => 'Товар удален из избранного',
            'alert-type' => 'success'
        );
        /* to User's personal account */
        return Redirect()->back()->with($notification);
    }
    /* end delete product from wishlist */
}
