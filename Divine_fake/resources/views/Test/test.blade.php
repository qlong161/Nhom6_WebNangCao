@foreach ($products as $product)
    @include('Partials.product-card', ['product' => $product])
@endforeach
