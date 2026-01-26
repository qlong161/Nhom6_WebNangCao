<div class="cart-item">
    <img
        src="{{ asset($item->attributes->image ?? 'image/default-product.png') }}"
        alt="{{ $item->name }}"
    >
    <div class="cart_in4Container">
        <div class="cart-item-info">
            <h4>{{ $item->name }}</h4>
            <p>{{ number_format($item->price) }}đ</p>
            <p>Số lượng: {{ $item->quantity }}</p>
        </div>

        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn-remove">Xóa</button>
        </form>
    </div>
</div>
