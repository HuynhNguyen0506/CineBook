<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Đăng nhập quản trị')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/cinebook-icon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin-login-body">
    <main class="admin-login-shell">
        <a class="admin-brand admin-login-brand" href="{{ route('admin.login') }}">
            <img class="admin-brand-mark" src="{{ asset('images/cinebook-icon.svg') }}" alt="" width="42" height="42">
            <span><strong>CineBook</strong><small>QUẢN TRỊ</small></span>
        </a>
        <div class="admin-eyebrow">KHU VỰC QUẢN TRỊ</div>
        <h1>@yield('heading', 'Đăng nhập')</h1>
        <p class="admin-login-description">Đăng nhập để quản lý hoạt động CineBook.</p>
        <x-alert />
        @yield('content')
    </main>
</body>
</html>
