@extends('layouts.app')

@section('title', $movie->exists ? 'Sửa phim' : 'Thêm phim mới')

@section('content')

<div class="mb-4">
    <h1 class="h3">
        {{ $movie->exists ? 'Sửa thông tin phim' : 'Thêm phim mới' }}
    </h1>
    <p class="text-secondary">
        Nhập thông tin phim và lựa chọn các tag phù hợp.
    </p>
</div>

<form method="POST"
    action="{{ $movie->exists
        ? route('admin.movies.update', $movie)
        : route('admin.movies.store') }}">

    @csrf

    @if($movie->exists)
    @method('PUT')
    @endif

    <div class="panel p-4">

        {{-- Tên phim --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Tên phim</label>
            <input type="text" name="title"
                class="form-control"
                value="{{ old('title', $movie->title) }}"
                required>
            @error('title')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Mô tả --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Mô tả</label>
            <textarea name="description" class="form-control"
                rows="4">{{ old('description', $movie->description) }}</textarea>
        </div>

        {{-- Thể loại --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Thể loại</label>
            <input type="text" name="genre"
                class="form-control"
                value="{{ old('genre', $movie->genre) }}"
                placeholder="Ví dụ: Hành động, Tình cảm"
                required>
        </div>

        {{-- Thời lượng --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Thời lượng (phút)</label>
            <input type="number" name="duration"
                class="form-control"
                value="{{ old('duration', $movie->duration) }}"
                min="1" required>
        </div>

        {{-- Ngày phát hành --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Ngày phát hành</label>
            <input type="date" name="release_date"
                class="form-control"
                value="{{ old('release_date', $movie->release_date?->format('Y-m-d')) }}">
        </div>

        {{-- Poster --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Link ảnh Poster</label>
            <input type="url" name="poster"
                class="form-control"
                value="{{ old('poster', $movie->poster) }}">
        </div>

        {{-- Trailer --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Link Trailer</label>
            <input type="url" name="trailer_url"
                class="form-control"
                value="{{ old('trailer_url', $movie->trailer_url) }}">
        </div>

        {{-- Trạng thái --}}
        <div class="mb-4">
            <label class="form-label fw-bold">Trạng thái</label>
            <select name="status" class="form-select" required>
                <option value="showing"
                    @selected(old('status', $movie->status ?? 'showing') == 'showing')>
                    Đang chiếu
                </option>

                <option value="coming"
                    @selected(old('status', $movie->status) == 'coming')>
                    Sắp chiếu
                </option>
            </select>
        </div>

        {{-- Tag phim --}}
        <div class="mb-4">
            <label class="form-label fw-bold">Tag phim</label>

            @php
            $selectedTags = old('tags', $movie->tags ?? []);
            @endphp

            <div class="row">
                @foreach($availableTags as $tag)
                <div class="col-md-4 col-6 mb-2">
                    <label class="form-check">
                        <input type="checkbox"
                            name="tags[]"
                            value="{{ $tag }}"
                            class="form-check-input"
                            @checked(in_array($tag, $selectedTags))>

                        <span class="form-check-label">
                            {{ $tag }}
                        </span>
                    </label>
                </div>
                @endforeach
            </div>

            @error('tags')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Nút chức năng --}}
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                {{ $movie->exists ? 'Cập nhật phim' : 'Lưu phim' }}
            </button>

            <a href="{{ route('admin.movies.index') }}"
                class="btn btn-secondary">
                Quay lại
            </a>
        </div>

    </div>
</form>

@endsection