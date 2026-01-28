@extends('admin.layouts.master')

@section('content')
<h2>Edit User</h2>

<form method="POST" action="{{ route('admin.users.update', $user) }}">
    @csrf
    @method('PUT')

    <p>
        <strong>Name:</strong> {{ $user->name }}
    </p>

    <p>
        <strong>Email:</strong> {{ $user->email }}
    </p>

    <p>
        <label>Role</label>
        <select name="role">
            <option value="user" @selected($user->role === 'user')>User</option>
            <option value="admin" @selected($user->role === 'admin')>Admin</option>
        </select>
    </p>

    <button type="submit">Save</button>
</form>
@endsection
