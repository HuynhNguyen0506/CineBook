@extends('layouts.admin')

@section('title', $seat->exists ? 'Sửa ghế' : 'Thêm ghế')

@section('content')
    <div class="mb-4">
        <h1 class="h3">{{ $seat->exists ? 'Cập nhật ghế' : 'Thêm ghế mới' }}</h1>
        <p class="text-secondary">Một vị trí ghế được xác định bằng phòng, hàng và số ghế.</p>
    </div>

    <form
        method="POST"
        action="{{ $seat->exists ? route('admin.seats.update', $seat) : route('admin.seats.store') }}"
    >
        @csrf
        @if($seat->exists)
            @method('PUT')
        @endif

        <div class="panel p-4">
            <div class="mb-3">
                <label class="form-label fw-bold">Phòng chiếu</label>
                <select name="screen_id" class="form-select" required>
                    <option value="">-- Chọn phòng --</option>
                    @foreach($screens as $screen)
                        <option value="{{ $screen->id }}" @selected(old('screen_id', $seat->screen_id) == $screen->id)>
                            {{ $screen->cinema->name }} - {{ $screen->name }}
                        </option>
                    @endforeach
                </select>
                @error('screen_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                @if($screens->isEmpty())
                    <div class="text-warning mt-2">Bạn cần tạo rạp và phòng chiếu trước khi thêm ghế.</div>
                @endif
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Hàng ghế</label>
                    <input
                        type="text"
                        name="row_label"
                        class="form-control text-uppercase"
                        value="{{ old('row_label', $seat->row_label) }}"
                        maxlength="3"
                        required
                        placeholder="Ví dụ: A">
                    <div class="form-text">Chỉ nhập chữ cái, tối đa 3 ký tự.</div>
                    @error('row_label')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Số ghế</label>
                    <input
                        type="number"
                        name="seat_number"
                        class="form-control"
                        value="{{ old('seat_number', $seat->seat_number) }}"
                        min="1"
                        max="999"
                        required
                        placeholder="Ví dụ: 1">
                    @error('seat_number')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Loại ghế</label>
                <select name="type" class="form-select" required>
                    <option value="standard" @selected(old('type', $seat->type ?? 'standard') === 'standard')>
                        Ghế thường
                    </option>
                    <option value="vip" @selected(old('type', $seat->type) === 'vip')>
                        Ghế VIP
                    </option>
                    <option value="couple" @selected(old('type', $seat->type) === 'couple')>
                        Ghế đôi
                    </option>
                </select>
                @error('type')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button
                    type="submit"
                    class="btn btn-primary"
                    @disabled($screens->isEmpty())>
                    {{ $seat->exists ? 'Lưu thay đổi' : 'Thêm ghế' }}
                </button>
                <a href="{{ route('admin.seats.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </div>
    </form>
@endsection
