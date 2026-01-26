<?php

namespace App\Services;

use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Support\Str;

class CartService
{
    /**
     * Cart key cố định bằng cookie
     * Không phụ thuộc login / logout
     */
    protected function getCartKey(): string
    {
        $key = request()->cookie('cart_key');

        if (!$key) {
            $key = Str::uuid()->toString();

            cookie()->queue(
                cookie('cart_key', $key, 60 * 24 * 30) // 30 ngày
            );
        }

        return $key;
    }

    public function add($product): void
    {
        Cart::session($this->getCartKey())->add([
            'id'       => $product->id,
            'name'     => $product->name,
            'price'    => $product->price,
            'quantity' => 1,
            'attributes' => [
                'image' => $product->image ?? null,
            ],
        ]);
    }

    public function getContent()
    {
        return Cart::session($this->getCartKey())->getContent();
    }

    public function remove($productId): void
    {
        Cart::session($this->getCartKey())->remove($productId);
    }

    public function clear(): void
    {
        Cart::session($this->getCartKey())->clear();
    }

    public function count(): int
    {
        return Cart::session($this->getCartKey())->getTotalQuantity();
    }
}
