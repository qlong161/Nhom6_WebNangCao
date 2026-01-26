<header>
    <div class="hihi">
    </div>
    <div class="header_container">
        <div class="logo_container">
            <a href="{{ route('home') }}">
                <img src="{{ asset('image/Logo.png')}}" alt="logo">
                <h1 class="logo">Lọ Store</h1>
            </a>
        </div>
        <div class="search-bar">
            <input type="text" placeholder="Tìm kiếm sản phẩm">
            <button>
            🔍︎
            </button>
        </div>
        <div class="user">
    @auth
    <!-- ĐÃ ĐĂNG NHẬP -->
    <div class="user-menu">
        <div class="user-avatar">
            <img
                src="{{ auth()->user()->avatar ?? asset('image/default-avatar.png') }}"
                alt="User Avatar"
            >
        </div>
        <p class="username">{{auth()->user()->name}}</p>
        <ul class="user-dropdown">
            <li>
                <a href="#">Quản lý tài khoản</a>
            </li>

            <li>
                <a href="#">Lịch sử đơn hàng</a>
            </li>

            <li class="logout">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <input type="hidden" name="redirect" value="{{ url()->current() }}">
                    <button type="submit">Đăng xuất</button>
                </form>

            </li>
        </ul>
    </div>
@else
    <!-- CHƯA ĐĂNG NHẬP -->
    <div class="user-menu">
        <div class="user-avatar">
            <img src="{{ asset('image/default-avatar.png') }}" alt="Guest Avatar">
        </div>

        <ul class="user_login">
            <li class="login">
                <a href="{{ route('auth.google.redirect', ['redirect' => url()->current()]) }}">
                    Đăng nhập
                </a>
            </li>
            <li class="register">
                <a href="{{ route('auth.google.redirect', ['redirect' => url()->current()]) }}">
                    Đăng ký
                </a>
            </li>
        </ul>
    </div>
@endauth

</div>

        <div class="cart">
        <a href="{{ route('cart.index') }}" class="cart-btn">
            <span class="cart-icon">🛒</span>
            <span class="cart-text">Giỏ hàng</span>
        </a>
        </div>
    </div>
    <nav class="main-nav">
    <div class="nav-left">
        <span class="menu-icon">☰</span>
        <span class="menu-text">Danh mục sản phẩm</span>
    </div>

    <ul class="nav-category">
        <li><a href="{{ route('category.show', 'hoc-tap') }}">Học tập</a></li>
        <li><a href="{{ route('category.show', 'giai-tri') }}">Giải trí</a></li>
        <li><a href="{{ route('category.show', 'van-phong') }}">Văn phòng</a></li>
        <li><a href="{{ route('category.show', 'game') }}">Game</a></li>
    </ul>
</nav>
</header>
