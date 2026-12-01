<nav class="navbar cb-nav sticky-top">
    <div class="container cb-nav-inner">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <span class="brand-mark">C</span><span>Cine<span class="brand-accent">Book</span></span>
        </a>

        <div class="cb-nav-links" aria-label="Điều hướng chính">
            <a class="nav-link cb-nav-button {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Trang chủ</a>
            <a class="nav-link cb-nav-button {{ request()->routeIs('movies.*') ? 'active' : '' }}" href="{{ route('movies.index') }}">Phim</a>
            <a class="nav-link cb-nav-button {{ request()->routeIs('reviews.*') ? 'active' : '' }}" href="{{ route('reviews.index') }}">Đánh giá</a>

            @auth
                @if(auth()->user()->role === 'user')
                    <a class="nav-link cb-nav-button {{ request()->routeIs('booking.*') ? 'active' : '' }}" href="{{ route('booking.history') }}">Vé của tôi</a>
                    <a class="nav-link cb-nav-button {{ request()->routeIs('notifications') ? 'active' : '' }}" href="{{ route('notifications') }}">Thông báo</a>
                    <a class="nav-link cb-nav-button {{ request()->routeIs('profile', 'edit.profile') ? 'active' : '' }}" href="{{ route('profile') }}">Tài khoản</a>
                    <form action="{{ route('logout') }}" method="POST" class="cb-nav-logout">
                        @csrf
                        <button class="nav-link cb-nav-button" type="submit">Đăng xuất</button>
                    </form>
                @endif
            @else
                <a class="nav-link cb-nav-button cb-nav-login {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Đăng nhập</a>
                <a class="nav-link cb-nav-button cb-nav-cta {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Đăng ký</a>
            @endauth
        </div>
    </div>
</nav>
