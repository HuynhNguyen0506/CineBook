@extends('layouts.auth')

@section('title', 'Đăng nhập - CineBook')
@section('heading', 'Chào mừng trở lại')
@section('subtitle', 'Đăng nhập để tiếp tục hành trình điện ảnh của bạn.')

@section('content')
    <form action="{{ route('submitLogin') }}" method="POST" class="auth-form">
        @csrf
        <div class="mb-3">
            <label for="login" class="form-label">Email hoặc số điện thoại</label>
            <input id="login" name="login" type="text" class="form-control" value="{{ old('login') }}"
                placeholder="Nhập email hoặc số điện thoại" autocomplete="username" required autofocus>
            @error('login')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <div class="d-flex justify-content-between align-items-center gap-2">
                <label for="password" class="form-label">Mật khẩu</label>
                <a class="auth-inline-link small" href="{{ route('password.request') }}">Quên mật khẩu?</a>
            </div>
            <div class="password-field">
                <input id="password" name="password" type="password" class="form-control"
                    placeholder="Nhập mật khẩu" autocomplete="current-password" required>
                <button
                    class="password-toggle"
                    type="button"
                    data-password-toggle="password"
                    aria-label="Hiện mật khẩu"
                >
                    Hiện
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        @if(session('login_captcha'))
            <x-turnstile />
        @endif
        <button type="submit" class="btn btn-primary btn-lg w-100 mt-3">Đăng nhập</button>
        <p class="auth-switch">Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký ngay</a></p>
    </form>
@endsection
