<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Support\Str;

class OrderService
{
    protected function cartKey()
    {
        return request()->cookie('cart_key');
    }

    public function createOrderFromCart($user): Order
    {
        $cartItems = Cart::session($this->cartKey())->getContent();

        if ($cartItems->isEmpty()) {
            abort(400, 'Giỏ hàng trống');
        }

        $total = Cart::session($this->cartKey())->getTotal();

        $order = Order::create([
            'user_id'        => $user->id,
            'order_code'     => strtoupper(Str::random(10)),
            'total_amount'   => $total,
            'payment_method' => 'vnpay',
            'payment_status' => 'pending',
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->id,
                'price'      => $item->price,
                'quantity'   => $item->quantity,
            ]);
        }

        return $order;
    }

    public function clearCart()
    {
        Cart::session($this->cartKey())->clear();
    }
}
