@extends('layouts.app') @section('title','Đăng ký') @section('content')<div class="auth-card">
    <h1 class="h3 mb-4">Tạo tài khoản</h1>
    <form method="POST" action="{{ route('register.post') }}">@csrf<div class="mb-3"><label class="form-label">Họ tên</label><input class="form-control" name="name" value="{{ old('name') }}" required></div>
        <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required></div>
        <div class="mb-3"><label class="form-label">Mật khẩu (ít nhất 8 ký tự)</label><input class="form-control" type="password" name="password" required></div>
        <div class="mb-3"><label class="form-label">Nhập lại mật khẩu</label><input class="form-control" type="password" name="password_confirmation" required></div><button class="btn btn-primary w-100">Đăng ký</button>
    </form>
</div>@endsection