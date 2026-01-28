@extends('admin.layouts.master')

@section('title', 'Dashboard')

@section('content')
<h1>Admin Dashboard</h1>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card p-3">Tổng sản phẩm</div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">Tổng đơn hàng</div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">Tổng user</div>
    </div>
</div>
@endsection
