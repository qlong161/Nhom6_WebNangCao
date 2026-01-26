<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService
    ) {}

    public function add(Product $product)
    {
        $this->cartService->add($product);
        return back();
    }
//đánh dấu
    public function index()
    {
        $items = $this->cartService->getContent();
        return view('cart.index', compact('items'));
    }

    public function remove($id)
    {
        $this->cartService->remove($id);
        return back();
    }
    
}
