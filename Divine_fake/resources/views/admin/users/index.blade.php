@extends('admin.layouts.master')

@section('content')
<h2>User Management</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Action</th>
    </tr>

    @foreach ($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->role }}</td>
        <td>
            <a href="{{ route('admin.users.edit', $user) }}">Edit</a>

            <form action="{{ route('admin.users.destroy', $user) }}"
                  method="POST"
                  style="display:inline">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Xoá user?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $users->links() }}
@endsection
