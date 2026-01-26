@extends('layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="pc-container">
        <div class="banner">
            <img src="{{ asset($product->banner)}}" alt="banner">
        </div>
        <div class="sidecontainer">
            <div class="product_in4">
                <p>Sản phẩm</p>
                <h1>{{$product->name}}</h1>
                <p>
                <i class="fa fa-box"></i>
                    Tình trạng:
                    @if ($product->is_active)
                        <span class="text-success fw-bold">Còn hàng</span>
                    @else
                        <span class="text-danger fw-bold">Hết hàng</span>
                    @endif
                </p>
                <p class="slug">Mã sản phẩm: {{ $product->slug }}</p>
                <p class="price">{{ number_format($product->price) }}đ</p>
                <div class="addtocart">
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            Thêm vào giỏ
                        </button>
                    </form>
                </div> 
            </div>
            <div class="description">
                <p class="haha">Mô tả sản phẩm: </p>
                <p>{{ $product->description}}</p>
            </div>

        </div>
    </div>
</div>

@endsection
