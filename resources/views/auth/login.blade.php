@extends('layouts.app') @section('title','Đăng nhập') @section('content')<div class="auth-card">
    <h1 class="h3 mb-4">Đăng nhập CineBook</h1>
    <form method="POST" action="{{ route('login.post') }}">@csrf<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required></div>
        <div class="mb-3"><label class="form-label">Mật khẩu</label><input class="form-control" type="password" name="password" required></div><button class="btn btn-primary w-100">Đăng nhập</button>
    </form>
    <p class="mt-3 mb-0 small">Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký</a></p>
</div>@endsection