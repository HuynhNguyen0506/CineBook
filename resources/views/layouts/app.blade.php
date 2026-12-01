<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','CineBook - Đặt vé xem phim')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark cb-nav">
        <div class="container"><a class="navbar-brand fw-bold" href="{{ route('movies.index') }}">🎬 CineBook</a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('movies.index') }}">Phim</a></li>@auth<li class="nav-item"><a class="nav-link" href="{{ route('booking.history') }}">Vé của tôi</a></li>@if(auth()->user()->role==='admin')<li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Quản trị</a></li>@endif @endauth
                </ul>
                <div class="d-flex gap-2 align-items-center">@auth<span class="text-light small">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-light btn-sm">Đăng xuất</button></form>@else<a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Đăng nhập</a><a class="btn btn-primary btn-sm" href="{{ route('register') }}">Đăng ký</a>@endauth
                </div>
            </div>
        </div>
    </nav>
    <main class="container py-4">@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif @if($errors->any())<div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>@endif @yield('content')</main>
    <footer class="text-center text-secondary py-4">© {{ date('Y') }} CineBook · Đặt vé xem phim trực tuyến</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>@stack('scripts')
</body>

</html>