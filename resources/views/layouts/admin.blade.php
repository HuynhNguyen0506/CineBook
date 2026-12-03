<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị CineBook')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/cinebook-icon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <img class="admin-brand-mark" src="{{ asset('images/cinebook-icon.svg') }}" alt="" width="42" height="42">
                <span><strong>CineBook</strong><small>QUẢN TRỊ</small></span>
            </a>

            <div class="admin-nav-caption">KHU VỰC QUẢN LÝ</div>
            <nav class="admin-nav" aria-label="Điều hướng quản trị">
                <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    <span aria-hidden="true">⌂</span> Tổng quan
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.movies.*') ? 'active' : '' }}"
                    href="{{ route('admin.movies.index') }}" @if(request()->routeIs('admin.movies.*')) aria-current="page" @endif>
                    <span aria-hidden="true">▣</span> Phim
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.cinemas.*') ? 'active' : '' }}"
                    href="{{ route('admin.cinemas.index') }}" @if(request()->routeIs('admin.cinemas.*')) aria-current="page" @endif>
                    <span aria-hidden="true">⌖</span> Rạp chiếu
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.screens.*') ? 'active' : '' }}"
                    href="{{ route('admin.screens.index') }}" @if(request()->routeIs('admin.screens.*')) aria-current="page" @endif>
                    <span aria-hidden="true">▤</span> Phòng chiếu
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.seats.*') ? 'active' : '' }}"
                    href="{{ route('admin.seats.index') }}" @if(request()->routeIs('admin.seats.*')) aria-current="page" @endif>
                    <span aria-hidden="true">▦</span> Ghế
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.showtimes.*') ? 'active' : '' }}"
                    href="{{ route('admin.showtimes.index') }}" @if(request()->routeIs('admin.showtimes.*')) aria-current="page" @endif>
                    <span aria-hidden="true">◷</span> Suất chiếu
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.pricing.*') ? 'active' : '' }}"
                    href="{{ route('admin.pricing.index') }}" @if(request()->routeIs('admin.pricing.*')) aria-current="page" @endif>
                    <span aria-hidden="true">₫</span> Quy tắc giá
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"
                    href="{{ route('admin.bookings.index') }}" @if(request()->routeIs('admin.bookings.*')) aria-current="page" @endif>
                    <span aria-hidden="true">▤</span> Đặt vé
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
                    href="{{ route('admin.reports.index') }}" @if(request()->routeIs('admin.reports.*')) aria-current="page" @endif>
                    <span aria-hidden="true">▥</span> Báo cáo
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"
                    href="{{ route('admin.reviews.index') }}" @if(request()->routeIs('admin.reviews.*')) aria-current="page" @endif>
                    <span aria-hidden="true">☆</span> Đánh giá
                </a>
            </nav>

            <div class="admin-sidebar-note">Quản lý nội dung và hoạt động CineBook.</div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="admin-workspace-heading">
                    <div class="admin-eyebrow">CINEBOOK ADMIN</div>
                    <span>Không gian quản lý</span>
                </div>
                <div class="admin-user-actions">
                    <span class="admin-user-avatar" aria-hidden="true">AD</span>
                    <span class="admin-user-name">Xin chào, {{ auth()->user()->name ?? 'Admin' }}</span>
                    <form action="{{ route('admin.logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">Đăng xuất</button>
                    </form>
                </div>
            </header>

            <main class="admin-content">
                <x-alert />
                @yield('content')
            </main>
            <footer class="admin-footer">CineBook · Khu vực quản trị</footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
