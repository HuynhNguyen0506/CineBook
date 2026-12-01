@extends('layouts.admin')

@section('title', $screen->exists ? 'Sửa phòng chiếu' : 'Thêm phòng chiếu')

@section('content')
<div class="mb-4">
    <h1 class="h3">{{ $screen->exists ? 'Cập nhật phòng chiếu' : 'Thêm phòng chiếu mới' }}</h1>
    <p class="text-secondary">Chọn rạp quản lý và đặt tên cho phòng. Số ghế sẽ tự động tính theo danh sách ghế đã tạo.</p>
</div>

<form method="POST" action="{{ $screen->exists ? route('admin.screens.update', $screen) : route('admin.screens.store') }}">
    @csrf
    @if($screen->exists) @method('PUT') @endif

    <div class="panel p-4">
        <div class="mb-3">
            <label class="form-label fw-bold">Rạp</label>
            <select name="cinema_id" class="form-select" required>
                <option value="">-- Chọn rạp --</option>
                @foreach($cinemas as $cinema)
                    <option value="{{ $cinema->id }}" @selected(old('cinema_id', $screen->cinema_id) == $cinema->id)>
                        {{ $cinema->name }} - {{ $cinema->city }}
                    </option>
                @endforeach
            </select>
            @error('cinema_id') <div class="text-danger">{{ $message }}</div> @enderror
            @if($cinemas->isEmpty())
                <div class="text-warning mt-2">Bạn cần thêm rạp trước khi tạo phòng chiếu.</div>
            @endif
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold">Tên phòng</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $screen->name) }}" required maxlength="255" placeholder="Ví dụ: Phòng 1">
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary" @disabled($cinemas->isEmpty())>{{ $screen->exists ? 'Lưu thay đổi' : 'Thêm phòng' }}</button>
            <a href="{{ route('admin.screens.index') }}" class="btn btn-secondary">Quay lại</a>
        </div>
    </div>
</form>
@endsection
