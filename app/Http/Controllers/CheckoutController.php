<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderProduct;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->withErrors('Cart is empty');
        }

        $name = auth()->user()->name ?? '';
        $email = auth()->user()->email ?? '';

        $validated = $request->validate([
            'name'    => 'required|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|max:50',
            'address' => 'required|max:255',
        ]);

        $total = collect($cart)->sum(
            fn ($item) => $item['price'] * $item['quantity']
        );

        $orderData = array_merge($validated, [
            'user_id' => auth()->id(),
            'total'   => $total,
            'status'  => 0,
        ]);

        DB::beginTransaction();

        try {
            // 1. создаём заказ
            $order = Order::create($orderData);

            // 2. создаём товары заказа
            foreach ($cart as $item) {
                OrderProduct::create([
                    'order_id'  => $order->id,
                    'product_id'=> $item['id'],
                    'name'      => $item['name'],
                    'price'     => $item['price'],
                    'quantity'  => $item['quantity'],
                    'image' => $item['image'] ?? null,
                    /*'subtotal'  => $item['price'] * $item['quantity'],*/
                ]);
            }

            // 3. очищаем корзину
            session()->forget('cart');

            DB::commit();

            return redirect()
                ->route('cart')
                ->with('success', 'The order has been successfully placed');

        } catch (\Throwable $e) {

            DB::rollBack();

            report($e);

            return back()->withErrors(
                'Error creating order'
            );
        }
    }

}
