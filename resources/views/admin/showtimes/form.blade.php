@extends('layouts.admin')

@section('title', $showtime->exists ? 'Sửa suất chiếu' : 'Thêm suất chiếu')

@section('content')
    <div class="mb-4">
        <h1 class="h3">
            {{ $showtime->exists ? 'Sửa suất chiếu' : 'Thêm suất chiếu mới' }}
        </h1>
        <p class="text-secondary">
            Thiết lập phim, rạp, phòng chiếu và thời gian chiếu.
        </p>
    </div>

    <form
        method="POST"
        action="{{ $showtime->exists
            ? route('admin.showtimes.update', $showtime)
            : route('admin.showtimes.store') }}"
    >
        @csrf

        @if($showtime->exists)
            @method('PUT')
        @endif

        <div class="panel p-4">
            {{-- Chọn phim --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Phim</label>
                <select name="movie_id" class="form-select" required>
                    <option value="">-- Chọn phim --</option>
                    @foreach($movies as $movie)
                        <option
                            value="{{ $movie->id }}"
                            @selected(old('movie_id', $showtime->movie_id) == $movie->id)>
                            {{ $movie->title }} ({{ $movie->duration }} phút)
                        </option>
                    @endforeach
                </select>
                @error('movie_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Chọn phòng chiếu --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Phòng chiếu</label>
                <select name="screen_id" class="form-select" required>
                    <option value="">-- Chọn phòng chiếu --</option>
                    @foreach($screens as $screen)
                        <option
                            value="{{ $screen->id }}"
                            @selected(old('screen_id', $showtime->screen_id) == $screen->id)>
                            {{ $screen->cinema->name }}
                            - {{ $screen->name }}
                            ({{ $screen->seats_count ?? $screen->capacity }} ghế)
                        </option>
                    @endforeach
                </select>

                @if($screens->isEmpty())
                    <div class="text-warning mt-2">Chưa có phòng chiếu. Hãy tạo rạp và phòng trước khi thêm suất chiếu.</div>
                @endif
                @error('screen_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Thời gian --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Ngày và giờ chiếu</label>
                <input
                    type="datetime-local"
                    name="starts_at"
                    class="form-control"
                    value="{{ old('starts_at', $showtime->starts_at?->format('Y-m-d\TH:i')) }}"
                    required>
                @error('starts_at')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <input
                type="hidden"
                name="base_price"
                value="{{ old('base_price', $showtime->base_price ?? 90000) }}">

            {{-- Trạng thái --}}
            <div class="mb-4">
                <label class="form-label fw-bold">Trạng thái</label>
                <select name="status" class="form-select" required>
                    <option
                        value="scheduled"
                        @selected(old('status', $showtime->status ?? 'scheduled') == 'scheduled')>
                        Đang hoạt động
                    </option>
                    <option
                        value="cancelled"
                        @selected(old('status', $showtime->status) == 'cancelled')>
                        Đã hủy
                    </option>
                </select>
            </div>

            {{-- Nút --}}
            <div class="d-flex gap-2">
                <button
                    type="submit"
                    class="btn btn-primary"
                    @disabled($movies->isEmpty() || $screens->isEmpty())>
                    {{ $showtime->exists ? 'Cập nhật suất chiếu' : 'Thêm suất chiếu' }}
                </button>
                <a href="{{ route('admin.showtimes.index') }}" class="btn btn-secondary">
                    Quay lại
                </a>
            </div>
        </div>
    </form>
@endsection