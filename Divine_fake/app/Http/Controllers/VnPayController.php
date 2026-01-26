<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Services\VnpayService;

class VnpayController extends Controller
{
    public function pay(string $orderCode, VnpayService $vnpayService)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();

        $paymentUrl = $vnpayService->createPaymentUrl($order);

        return redirect($paymentUrl);
    }
    public function vnpayReturn(Request $request, VnpayService $vnpayService)
    {
        $order = $vnpayService->handleReturn($request->all());

        return view('payment.result', compact('order'));
    }
}
