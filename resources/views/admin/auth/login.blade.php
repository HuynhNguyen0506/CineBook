@extends('layouts.admin-auth')

@section('title', 'Đăng nhập quản trị')
@section('heading', 'CineBook Admin')

@section('content')
    <form method="POST" action="{{ route('admin.submit') }}">
        @csrf

        <div class="mb-3">
            <label for="login" class="form-label">Email hoặc số điện thoại</label>
            <input
                id="login"
                name="login"
                type="text"
                class="form-control"
                value="{{ old('login') }}"
                required
                autofocus
            >
            @error('login')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mật khẩu</label>
            <input
                id="password"
                name="password"
                type="password"
                class="form-control"
                required
            >
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Đăng nhập quản trị</button>
        <a href="{{ route('home') }}" class="btn btn-link w-100 mt-2">Quay về trang chủ</a>
    </form>
@endsection
