@extends('layouts.auth')

@section('title', 'Đặt lại mật khẩu - CineBook')
@section('heading', 'Tạo mật khẩu mới')
@section('subtitle', 'Chọn mật khẩu mới để tiếp tục sử dụng tài khoản CineBook.')

@section('content')
    <form action="{{ route('password.update') }}" method="POST" class="auth-form">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ old('email', $email) }}">

        <div class="mb-3">
            <label for="password" class="form-label">Mật khẩu mới</label>
            <div class="password-field">
                <input id="password" type="password" name="password" class="form-control"
                    placeholder="Ít nhất 6 ký tự" autocomplete="new-password" minlength="6" required autofocus>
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

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Xác nhận mật khẩu mới</label>
            <div class="password-field">
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control"
                    placeholder="Nhập lại mật khẩu mới" autocomplete="new-password" required>
                <button
                    class="password-toggle"
                    type="button"
                    data-password-toggle="password_confirmation"
                    aria-label="Hiện xác nhận mật khẩu"
                >
                    Hiện
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100 mt-2">Lưu mật khẩu mới</button>
        <a href="{{ route('login') }}" class="btn btn-link w-100 mt-2">Quay lại đăng nhập</a>
    </form>
@endsection
