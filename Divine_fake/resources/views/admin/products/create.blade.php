@extends('admin.layouts.master')

@section('page_title', 'Thêm sản phẩm')

@section('content')
<h1 class="mb-4">Thêm sản phẩm</h1>

<form action="{{ route('admin.products.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    {{-- Tên --}}
    <div class="mb-3">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name') }}"
               required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Giá --}}
    <div class="mb-3">
        <label class="form-label">Giá</label>
        <input type="number"
               name="price"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price') }}"
               required>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Danh mục --}}
    <div class="mb-3">
        <label class="form-label">Danh mục</label>
        <select name="category_id"
                class="form-control @error('category_id') is-invalid @enderror"
                required>
            <option value="">-- Chọn danh mục --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Ảnh --}}
    <div class="mb-3">
        <label class="form-label">Ảnh sản phẩm</label>
        <input type="file"
               name="image"
               class="form-control @error('image') is-invalid @enderror">
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Banner --}}
    <div class="mb-3">
        <label class="form-label">Banner (tuỳ chọn)</label>
        <input type="file"
               name="banner"
               class="form-control @error('banner') is-invalid @enderror">
        @error('banner') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Mô tả --}}
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description"
                  rows="4"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-primary">Thêm sản phẩm</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Quay lại</a>

</form>
@endsection
