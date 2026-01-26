@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')

@include('partials.home.hero')

{{-- PRODUCT --}}
<section class="Product-list">
    <div class="container has-bg">
        <h3 class="product-intro">Sản phẩm bán chạy 🔥</h3>

        <div class="card-container">
            @foreach($featuredProducts as $product)
                <div class="card">
                    @include('partials.product-card', [
                        'product' => $product
                    ])
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
@include('partials.home.cta')

@endsection
