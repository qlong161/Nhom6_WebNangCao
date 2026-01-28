<div class="bg-dark text-white p-3" style="width: 240px; min-height: 100vh;">
    <h4 class="mb-4">ADMIN</h4>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">Dashboard</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.categories.index') }}" class="nav-link text-white">Category</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.products.index') }}" class="nav-link text-white">Product</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.users.index') }}" class="nav-link text-white">User</a>
        </li>
    </ul>
</div>
