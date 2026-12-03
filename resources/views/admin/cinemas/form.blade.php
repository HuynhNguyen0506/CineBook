@extends('layouts.admin')

@section('title', $cinema->exists ? 'Sửa rạp' : 'Thêm rạp')

@section('content')
    <div class="mb-4">
        <h1 class="h3">{{ $cinema->exists ? 'Cập nhật rạp' : 'Thêm rạp mới' }}</h1>
        <p class="text-secondary">Nhập thông tin cơ bản của rạp chiếu phim.</p>
    </div>

    <form
        method="POST"
        action="{{ $cinema->exists ? route('admin.cinemas.update', $cinema) : route('admin.cinemas.store') }}"
    >
        @csrf
        @if($cinema->exists)
            @method('PUT')
        @endif

        <div class="panel p-4">
            <div class="mb-3">
                <label class="form-label fw-bold">Tên rạp</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $cinema->name) }}"
                    required
                    maxlength="255">
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Địa chỉ</label>
                <input
                    type="text"
                    name="address"
                    class="form-control"
                    value="{{ old('address', $cinema->address) }}"
                    required
                    maxlength="255">
                @error('address')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Thành phố</label>
                <input
                    type="text"
                    name="city"
                    class="form-control"
                    value="{{ old('city', $cinema->city) }}"
                    required
                    maxlength="255">
                @error('city')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    {{ $cinema->exists ? 'Lưu thay đổi' : 'Thêm rạp' }}
                </button>
                <a href="{{ route('admin.cinemas.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </div>
    </form>
@endsection