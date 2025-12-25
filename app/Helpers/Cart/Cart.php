<?php

namespace App\Helpers\Cart;

use App\Models\Product;

class Cart
{
    //Add to Cart
    public static function add2Cart(int $productId, int $quantity = 1): bool
    {
        $added = false;
        if (self::hasProductInCart($productId)) {
            session(["cart.{$productId}.quantity" => session("cart.{$productId}.quantity") + $quantity]);
            $added = true;
        } else {
            $product = Product::find($productId);
            if ($product) {
                $new_product = [
                    "id" => $product->id,
                    "title" => $product->title,
                    "price" => $product->price,
                    "image" => $product->image1,
                    "quantity" => $quantity,
                ];
            }
            session(["cart.{$productId}" => $new_product]);
            $added = true;
        }

        return $added;
    }

    //Remove from Cart
    public static function removeProductFromCart(int $productId): bool
    {
        if (self::hasProductInCart($productId)) {
            session()->forget("cart.{$productId}");
            return true;
        }

        return false;
    }

       /* if(Cart::removeProductFromCart($productId)) {
            $this->js("toastr.success('Товар удален из корзины')");
            $this->dispatch('cart-updated');
        } else {
            $this->js("toastr.error('Не удалось удалить товар из корзины')");
        }*/
    /*}*/


    //Get Cart
    public static function getCart(): array
    {
        return session('cart') ?: [];
    }

    //ClearCart
    public static function clearCart()
    {
        session()->forget('cart');
    }

    //Get Cart Total
    public static function getCartTotal(): int
    {
        $total = 0;
        $cart = self::getCart();
        foreach ($cart as $item) {
            $total += $item["price"] * $item["quantity"];
        }
        return $total;
    }


    //Get Cart Items
    public static function getCartQuantityItems(): int
    {
        return count(self::getCart());
    }

    //Get Cart Quantity
    public static function getCartQuantityTotal(): int
    {
        $cart = self::getCart();
        return array_sum(array_column($cart, 'quantity'));
    }

    //Has Products in Cart
    public static function hasProductInCart(int $productId): bool
    {
        return session()->has("cart.$productId");
    }

    //Update Quantity
}
