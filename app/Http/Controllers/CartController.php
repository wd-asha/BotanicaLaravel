<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**********************************/
    /* The user went to the cart page */
    public function index()
    {
        /* All contents of the Cart */
        $cart = session('cart', []);
        /* Total cost of the Cart */
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        /* Product categories for header */
        $categories = Category::all();
        /* All products */
        $products = Product::all();
        /* All favorite products */
        $favorites = Wishlist::all();
        /* Count favorite products (for header favorites icon) */
        $totalFavorites = Wishlist::count();

        /* Passing data to the template */
        return view('cart', compact(
                'products',
                'favorites',
                'totalFavorites',
                'cart',
                'total',
                'categories'));
    }

    /******************************************/
    /* The user added the product to the cart */
    public function add(Request $request)
    {
        /* Validate the received data */
        $request->validate([
            'id'    => 'required|integer',
            'name'  => 'required|string',
            'price' => 'required|numeric',
            'image' => 'nullable|string',
        ]);
        /* Read all contents of the Cart */
        $cart = session('cart', []);
        $id = $request->id;
        /* If such a Product is already in the Cart */
        if (isset($cart[$id])) {
            /* only increasing its quantity */
            $cart[$id]['quantity']++;
        } else {
            /* otherwise, add the Product in The Cart */
            $cart[$id] = [
                'id'       => $id,
                'name'     => $request->name,
                'price'    => $request->price,
                'image'    => $request->image,
                'quantity' => 1,
            ];
        }
        /* Save the cart */
        session(['cart' => $cart]);

        /* Returning the number of items in the cart (for header cart icon) */
        return response()->json([
            'success' => true,
            'count'   => array_sum(array_column($cart, 'quantity')),
        ]);
    }

    /*********************************************************/
    /* The user changed the Quantity of the item in the Cart */
    public function update(Request $request)
    {
        /* Validate the received data */
        $request->validate([
            'id'       => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);
        /* Read all contents of the Cart */
        $cart = session('cart', []);
        $id = $request->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            session(['cart' => $cart]);
        }

        /* Returning the number of items in the cart (for header cart icon) */
        return response()->json([
            'success' => true,
            'count'   => array_sum(array_column($cart, 'quantity')),
        ]);
    }

    /**********************************/
    /* Removing an item from the cart */
    public function remove(Request $request)
    {
        /* Validate the received data */
        $request->validate(['id' => 'required|integer']);
        /* Read all contents of the Cart */
        $cart = session('cart', []);
        $id = $request->id;

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        }

        /* Returning the number of items in the cart (for header cart icon) */
        return response()->json([
            'success' => true,
            'count'   => array_sum(array_column($cart, 'quantity')),
        ]);
    }

}
