@extends('admin.layouts.master')

@section('page_title', 'Sửa sản phẩm')

@section('content')
<h1 class="mb-4">Sửa sản phẩm</h1>

<form method="POST"
      action="{{ route('admin.products.update', $product) }}"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    {{-- Tên --}}
    <div class="mb-3">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $product->name) }}"
               required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Giá --}}
    <div class="mb-3">
        <label class="form-label">Giá</label>
        <input type="number"
               name="price"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $product->price) }}"
               required>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Danh mục --}}
    <div class="mb-3">
        <label class="form-label">Danh mục</label>
        <select name="category_id"
                class="form-control @error('category_id') is-invalid @enderror"
                required>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- IMAGE --}}
    <div class="mb-3">
        <label class="form-label">Ảnh sản phẩm</label><br>

        @if($product->image)
            <img src="{{ asset($product->image) }}"
                 style="width:120px; margin-bottom:10px; border-radius:6px;">
        @endif

        <input type="file"
               name="image"
               class="form-control @error('image') is-invalid @enderror">
        <small class="text-muted">Bỏ trống nếu không đổi ảnh</small>

        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- BANNER --}}
    <div class="mb-3">
        <label class="form-label">Banner</label><br>

        @if($product->banner)
            <img src="{{ asset($product->banner) }}"
                 style="width:220px; margin-bottom:10px; border-radius:6px;">
        @endif

        <input type="file"
               name="banner"
               class="form-control @error('banner') is-invalid @enderror">
        <small class="text-muted">Bỏ trống nếu không đổi banner</small>

        @error('banner') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Mô tả --}}
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description"
                  class="form-control @error('description') is-invalid @enderror"
                  rows="4">{{ old('description', $product->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-primary">Cập nhật</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Quay lại</a>

</form>
@endsection
