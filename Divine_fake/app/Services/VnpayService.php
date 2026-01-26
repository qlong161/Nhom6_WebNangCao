<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class VnpayService
{
    public function createPaymentUrl(Order $order): string
    {
        $vnpUrl        = config('vnpay.url');
        $vnpTmnCode    = config('vnpay.tmn_code');
        $vnpHashSecret = config('vnpay.hash_secret');
        $vnpReturnUrl  = config('vnpay.return_url');

        $inputData = [
            'vnp_Version'    => '2.1.0',
            'vnp_Command'    => 'pay',
            'vnp_TmnCode'    => $vnpTmnCode,
            'vnp_Amount'     => $order->total_amount * 100, // bắt buộc *100
            'vnp_CurrCode'   => 'VND',
            'vnp_TxnRef'     => (string) $order->order_code,
            'vnp_OrderInfo'  => 'Thanh toan don hang ' . $order->order_code,
            'vnp_OrderType'  => 'billpayment',
            'vnp_Locale'     => 'vn',
            'vnp_ReturnUrl'  => $vnpReturnUrl,
            'vnp_IpAddr'     => request()->ip(),
            'vnp_CreateDate' => date('YmdHis'),
        ];

        // 🔥 BẮT BUỘC sort theo key A-Z
        ksort($inputData);

        // 🔥 HASH STRING – THEO ĐÚNG PDF
        $queryString = http_build_query($inputData, '', '&', PHP_QUERY_RFC3986);

        $secureHash = hash_hmac('sha512', $queryString, $vnpHashSecret);

        return $vnpUrl . '?' . $queryString . '&vnp_SecureHash=' . $secureHash;
    }


    public function redirectToVnpay(string $orderCode): string
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        $user  = Auth::user();

        if (!$user || $order->user_id !== $user->id) {
            abort(403);
        }

        if ($order->payment_status !== 'pending') {
            abort(400, 'Đơn hàng không hợp lệ');
        }

        return $this->createPaymentUrl($order);
    }

     public function handleReturn(array $input): Order
    {
        if (!$this->verifyReturn($input)) {
            abort(403, 'Sai chữ ký VNPay');
        }

        $order = Order::where('order_code', $input['vnp_TxnRef'])
            ->lockForUpdate()
            ->firstOrFail();

        DB::transaction(function () use ($order, $input) {
            if ($input['vnp_ResponseCode'] === '00') {
                $order->update([
                    'payment_status' => 'success',
                    'payment_code'   => $input['vnp_TransactionNo'],
                ]);
            } else {
                $order->update([
                    'payment_status' => 'failed',
                ]);
            }
        });

        return $order;
    }

    public function verifyReturn(array $input): bool
    {
        $vnpHashSecret = config('vnpay.hash_secret');
        $vnpSecureHash = $input['vnp_SecureHash'] ?? '';

        unset($input['vnp_SecureHash'], $input['vnp_SecureHashType']);

        ksort($input);

        $queryString = http_build_query($input, '', '&', PHP_QUERY_RFC3986);

        $hash = hash_hmac('sha512', $queryString, $vnpHashSecret);

        return hash_equals($hash, $vnpSecureHash);
    }
}
