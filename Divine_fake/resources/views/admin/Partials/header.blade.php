<header class="admin-header">
    <div class="header-left">
        <h2 class="page-title">
            @yield('page_title', 'Dashboard')
        </h2>
    </div>

    <div class="header-right">
        <div class="admin-user">
            <div class="admin-info">
                <span class="admin-name">
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>
                <small class="admin-role">Administrator</small>
            </div>

            <img
                src="https://ui-avatars.com/api/?name={{ auth()->user()->name ?? 'Admin' }}&background=4f46e5&color=fff"
                alt="avatar"
                class="admin-avatar"
            >

            <div class="admin-dropdown">
                <a href="#">👤 Hồ sơ</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">🚪 Đăng xuất</button>
                </form>
            </div>
        </div>
    </div>
</header>
