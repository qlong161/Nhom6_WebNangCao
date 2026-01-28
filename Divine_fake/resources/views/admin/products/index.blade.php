{{-- resources/views/admin/products/index.blade.php --}}

@extends('admin.layouts.master')

@section('content')
<h1 class="product_index112">Quản lý sản phẩm</h1>

<a class="add_product_hihi" href="{{ route('admin.products.create') }}">➕ Thêm sản phẩm</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Danh mục</th>
        <th>Giá</th>
        <th>Hành động</th>
    </tr>

    @foreach($products as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->category?->name }}</td>
        <td>{{ number_format($product->price) }} đ</td>
        <td>
            <a href="{{ route('admin.products.edit', $product) }}">✏️</a>

            <form action="{{ route('admin.products.destroy', $product) }}"
                  method="POST"
                  style="display:inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Xoá?')">🗑</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $products->links() }}
@endsection
