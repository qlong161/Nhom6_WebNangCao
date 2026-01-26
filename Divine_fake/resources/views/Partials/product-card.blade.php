<div class="product-card">
    <a href="{{ route('product.show', $product->slug) }}">
        <div class="product-image">
            <img
                src="{{ asset($product->image ?? 'image/default-product.png') }}"
                alt="{{ $product->name }}"
            >
        </div>

        <div class="product-info">
            <h3 class="product-name">{{ $product->name }}</h3>
            <p class="product-price">
                {{ number_format($product->price) }}đ
            </p>
            <div class="buynow">
                <button>Mua ngay</button>
            </div>
        </div>
        
    </a>
</div>

