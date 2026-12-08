<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tài khoản CineBook')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/cinebook-icon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="auth-body">
    <x-navbar />
    <div class="auth-page">
        <main class="auth-shell">
            <aside class="auth-aside">
                <span class="hero-kicker">🎬 Trải nghiệm điện ảnh</span>
                <h2>Một buổi tối hay bắt đầu từ một bộ phim tuyệt vời.</h2>
                <p>Tìm phim đang chiếu, chọn chỗ ngồi yêu thích và lưu vé ngay trên CineBook.</p>
                <div class="auth-aside-note"><span>✦</span> Chọn phim. Chọn ghế. Tận hưởng.</div>
            </aside>

            <section class="auth-main">
                @php
                    $authBackUrl = session('url.intended', route('home'));
                    $appBaseUrl = rtrim(url('/'), '/');
                    $backHost = is_string($authBackUrl) ? parse_url($authBackUrl, PHP_URL_HOST) : null;
                    $appHost = parse_url($appBaseUrl, PHP_URL_HOST);
                    if (!is_string($authBackUrl) || $backHost !== $appHost) {
                        $authBackUrl = route('home');
                    }
                @endphp
                <a class="auth-back" href="{{ $authBackUrl }}" aria-label="Quay lại trang trước">
                    <span aria-hidden="true">←</span> Quay lại
                </a>
                <div class="auth-heading">
                    <div class="section-eyebrow">Tài khoản CineBook</div>
                    <h1>@yield('heading', 'Tài khoản')</h1>
                    @hasSection('subtitle')
                        <p>@yield('subtitle')</p>
                    @endif
                </div>
                <x-alert />
                @yield('content')
            </section>
        </main>

        <footer class="auth-footer">© {{ date('Y') }} CineBook <span>·</span> Hẹn gặp bạn ở rạp!</footer>
    </div>
    @stack('scripts')
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
