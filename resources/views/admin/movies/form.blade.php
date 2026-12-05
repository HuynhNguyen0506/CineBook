@extends('layouts.admin')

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

    <form
        method="POST"
        action="{{ $movie->exists
            ? route('admin.movies.update', $movie)
            : route('admin.movies.store') }}"
    >
        @csrf

        @if($movie->exists)
            @method('PUT')
        @endif

        <div class="panel p-4">
            {{-- Tên phim --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Tên phim</label>
                <input
                    type="text"
                    name="title"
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
                <textarea
                    name="description"
                    class="form-control"
                    rows="4">{{ old('description', $movie->description) }}</textarea>
            </div>

            {{-- Thể loại --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Thể loại</label>
                <select name="genre" class="form-select" required>
                    <option value="">-- Chọn thể loại --</option>
                    @foreach($availableGenres as $genre)
                        <option value="{{ $genre }}" @selected(old('genre', $movie->genre) === $genre)>
                            {{ $genre }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Thời lượng --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Thời lượng (phút)</label>
                <input
                    type="number"
                    name="duration_minutes"
                    class="form-control"
                    value="{{ old('duration_minutes', $movie->duration_minutes) }}"
                    min="1"
                    required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Ngôn ngữ</label>
                    <input
                        type="text"
                        name="language"
                        class="form-control"
                        value="{{ old('language', $movie->language) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Đạo diễn</label>
                    <input
                        type="text"
                        name="director"
                        class="form-control"
                        value="{{ old('director', $movie->director) }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Diễn viên (phân cách bằng dấu phẩy)</label>
                <input
                    type="text"
                    name="cast_members"
                    class="form-control"
                    value="{{ old('cast_members', implode(', ', $movie->cast_members ?? [])) }}">
            </div>

            {{-- Ngày phát hành --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Ngày phát hành</label>
                <input
                    type="date"
                    name="release_date"
                    class="form-control"
                    value="{{ old('release_date', $movie->release_date?->format('Y-m-d')) }}">
            </div>

            {{-- Poster --}}
            <div class="mb-3">
                <label class="form-label fw-bold" for="poster_path">Đường dẫn Poster</label>
                <input
                    id="poster_path"
                    type="text"
                    name="poster_path"
                    class="form-control"
                    value="{{ old('poster_path', $movie->poster_path) }}"
                    placeholder="posters/ten-phim.jpg">
                <div class="form-text">Dùng đường dẫn trong public, ví dụ: posters/mai.jpg</div>
            </div>

            {{-- Trailer --}}
            <div class="mb-3">
                <label class="form-label fw-bold" for="trailer_url">Trailer</label>
                <input
                    id="trailer_url"
                    type="text"
                    name="trailer_url"
                    class="form-control"
                    list="trailer-videos"
                    value="{{ old('trailer_url', $movie->trailer_url) }}">
                <datalist id="trailer-videos">
                    @foreach($trailerVideos as $trailerVideo)
                        <option value="{{ $trailerVideo }}">
                    @endforeach
                </datalist>
                <div class="form-text">Chọn video trong thư mục public/videos hoặc nhập URL http(s).</div>
                @error('trailer_url')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Trạng thái --}}
            <div class="mb-4">
                <label class="form-label fw-bold">Trạng thái</label>
                <select name="status" class="form-select" required>
                    <option
                        value="showing"
                        @selected(old('status', $movie->status ?? 'showing') == 'showing')>
                        Đang chiếu
                    </option>
                    <option
                        value="coming_soon"
                        @selected(old('status', $movie->status) == 'coming_soon')>
                        Sắp chiếu
                    </option>
                    <option value="ended" @selected(old('status', $movie->status) == 'ended')>
                        Đã chiếu
                    </option>
                </select>
            </div>

            {{-- Nút chức năng --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    {{ $movie->exists ? 'Cập nhật phim' : 'Lưu phim' }}
                </button>
                <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">
                    Quay lại
                </a>
            </div>
        </div>
    </form>
@endsection