@extends('layouts.app')

@section('content')
<div class="container">
    <div class="category_header">
        <h2>{{ $category->name }}</h2>
        <p>{{ $category->description}}</p>
    </div>
    <div class="product-container">
        @if($category->products->count())
            <div class="product-grid">
                @foreach($category->products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @else
            <p>Danh mục này chưa có sản phẩm</p>
        @endif
    </div>
</div>
@endsection
