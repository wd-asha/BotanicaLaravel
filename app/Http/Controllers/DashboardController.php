<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    /********************************/
    /* Данные для страницы аккаунта */
    public function index()
    {
        /* авторизованный пользователь */
        $user = Auth::user();
        /* избранные товары авторизованного пользователя */
        $favorites = Wishlist::with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->get();
        /* количество избранных товаров авторизованного пользователя (для header) */
        $totalFavorites = Wishlist::count();
        /* заказы авторизованного пользователя */
        $orders = Order::where('user_id', Auth::id())
            ->with('products')
            ->latest()
            ->get();
        /* отмененные заказы авторизованного пользователя */
        $cancelledOrders = Order::onlyTrashed()
            ->where('user_id', Auth::id())
            ->with('products')
            ->get();
        /* категории для строки поиска */
        $categories = Category::all();
        /* передаем данные в шаблон аккаунта */
        return view('dashboard', compact('totalFavorites', 'favorites', 'orders', 'cancelledOrders', 'categories'));
    }


    /*public function orders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('products')
            ->latest()
            ->get();

        return view('dashboard', compact('orders'));
    }*/

    /**************************************/
    /* Отмена пользователем своего заказа */
    public function cancelOrder(Order $order)
    {
        /* попытка отменить не свой заказ */
        if ($order->user_id !== Auth::id()) {
            /* доступ запрещен */
            abort(403);
        }
        /* попытка отменить уже отмененный заказ */
        if ($order->status) {
            /* возвращаемся с сообщением */
            return back()->with('error', 'Order canceled already.');
        }
        /* удаляем заказ (SoftDelete) */
        $order->delete();
        /* возвращаемся с сообщением */
        return back()->with('success', 'Order canceled.');
    }

    /************************************************/
    /* Смена пользователем своего телефона и адреса */
    public function updateAddress(Request $request)
    {
        /* проверяем входящие данные от пользователя */
        $validated = $request->validate([
            'phone'   => 'string|max:50',
            'address' => 'string|max:255',
        ]);
        /* обновляем данные авторизованного пользователя */
        $user = Auth::user();
        $user->update($validated);
        /* возвращаемся с сообщением */
        return back()->with('success', 'Address and phone updated.');
    }

    /************************************************/
    /* Смена пользователем своего имени, email и пароля */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        /* проверяем входящие данные от пользователя */
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            // пароль валидируется, только если заполнен
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $data = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        // сохраняем пароль, только если он действительно введен
        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }
        /* сохраняем данные пользователя */
        $user->update($data);
        /* возвращаемся с сообщением */
        return back()->with('success', 'Profile updated.');
    }

}
