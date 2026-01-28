@extends('admin.layouts.master')

@section('content')
<h2>Category</h2>

<a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-3">+ Thêm</a>

<table class="table">
    @foreach($categories as $cat)
    <tr>
        <td>{{ $cat->name }}</td>
        <td>
            <a href="{{ route('admin.categories.edit', $cat) }}">Sửa</a>
            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
