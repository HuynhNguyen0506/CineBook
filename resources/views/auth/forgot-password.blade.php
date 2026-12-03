@extends('layouts.auth')

@section('title', 'Quên mật khẩu - CineBook')
@section('heading', 'Quên mật khẩu?')
@section('subtitle', 'Nhập email tài khoản, chúng tôi sẽ gửi cho bạn liên kết đặt lại mật khẩu.')

@section('content')
    <form action="{{ route('password.email') }}" method="POST" class="auth-form">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email tài khoản</label>
            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}"
                placeholder="ban@email.com" autocomplete="email" required autofocus>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary btn-lg w-100 mt-2">Gửi liên kết đặt lại</button>
        <a href="{{ route('login') }}" class="btn btn-link w-100 mt-2">Quay lại đăng nhập</a>
    </form>
@endsection
