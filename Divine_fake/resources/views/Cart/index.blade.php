@extends('layouts.app')

@section('content')
<div class="cart-wrapper">
    <h1>Giỏ hàng của bạn</h1>

    @if($items->count())
        <div class="cart-container">
            <div class="cart-items">
                @foreach($items as $item)
                    @include('partials.cart-item', ['item' => $item])

                @endforeach
            </div>

            <div class="cart-summary">
                <p>
                    <h3>Tổng tiền:</h3>
                    <strong>
                        {{ number_format($items->sum(fn($i) => $i->price * $i->quantity)) }}đ
                    </strong>
                </p>

                @guest
                    <a href="{{ route('auth.google.redirect') }}" class="btn-login">
                        Đăng nhập để thanh toán
                    </a>
                @else
                    @if ($items->isEmpty())
                        <button class="btn-checkout" disabled>
                            🛒 Giỏ hàng trống
                        </button>
                    @else
                        {{-- Form này sẽ gọi đến CheckoutController@checkout --}}
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            {{-- Truyền tổng tiền để controller xử lý nếu cần --}}
                            @php 
                                $total = $items->sum(fn($i) => $i->price * $i->quantity);
                            @endphp
                            <input type="hidden" name="amount" value="{{ $total }}">
                            
                            <button type="submit" class="btn-checkout">
                                Thanh toán VNPAY ({{ number_format($total) }}đ)
                            </button>
                        </form>
                    @endif 
                @endguest
            </div>
        </div>
    @else
        <p>Giỏ hàng của bạn đang trống.</p>
    @endif
</div>
@endsection
