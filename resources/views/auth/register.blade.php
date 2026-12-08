@extends('layouts.auth')

@section('title', 'Đăng ký - CineBook')
@section('heading', 'Tạo tài khoản')
@section('subtitle', 'Tham gia CineBook để đặt vé và lưu lại những bộ phim yêu thích.')

@section('content')
    <form action="{{ route('submitRegister') }}" method="POST" class="auth-form">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label for="name" class="form-label">Họ và tên</label>
                <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}"
                    placeholder="Tên hiển thị của bạn" autocomplete="name" maxlength="100" required>
                @error('name')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label">Số điện thoại</label>
                <input id="phone" type="tel" name="phone" class="form-control" value="{{ old('phone') }}"
                    placeholder="09xxxxxxxx" autocomplete="tel" inputmode="tel" required>
                @error('phone')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}"
                    placeholder="ban@email.com" autocomplete="email" required>
                @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="password" class="form-label">Mật khẩu</label>
                <div class="password-field">
                    <input id="password" type="password" name="password" class="form-control"
                        placeholder="Ít nhất 6 ký tự" autocomplete="new-password" minlength="6" required>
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
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Xác nhận mật khẩu</label>
                <div class="password-field">
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control"
                        placeholder="Nhập lại mật khẩu" autocomplete="new-password" required>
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
            <div class="col-12">
                <x-turnstile />
            </div>
        </div>

        <aside class="signup-benefits" aria-label="Quyền lợi thành viên CineBook">
            <div class="signup-benefits-title">
                <span aria-hidden="true">🎁</span>
                <h2>Ưu đãi thành viên</h2>
            </div>
            <ul>
                <li>Theo dõi chương trình ưu đãi và mã vé do các rạp công bố.</li>
                <li>Lưu lịch sử đặt chỗ và tra cứu vé điện tử thuận tiện.</li>
            </ul>
            <p class="mb-0">Ưu đãi áp dụng theo chương trình và điều kiện của từng rạp.</p>
        </aside>

        <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">Tạo tài khoản</button>
        <p class="auth-switch">Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
    </form>
@endsection
