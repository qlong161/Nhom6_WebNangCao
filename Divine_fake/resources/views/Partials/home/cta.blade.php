<section class="home-cta">
    <div class="container">
        <div class="cta-box">
            <h2>Mua tài khoản bản quyền giá tốt 🔥</h2>
            <p>An toàn – nhanh chóng – hỗ trợ 24/7</p>

            @auth
                <a href="{{ route('home') }}" class="btn btn-light btn-lg">
                    Khám phá ngay
                </a>
            @else
                <a href="{{ route('auth.google.redirect') }}" class="btn btn-light btn-lg">
                    Đăng nhập để mua
                </a>
            @endauth
        </div>
    </div>
</section>
