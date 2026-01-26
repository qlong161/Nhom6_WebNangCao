<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CheckoutController extends Controller
{
    public function checkout(OrderService $orderService)
    {
        $order = $orderService->createOrderFromCart(Auth::user());


        return redirect()->route('vnpay.pay', $order->order_code);
    }
}