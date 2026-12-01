@extends('layouts.app')

@section('title','Danh sách phim - CineBook')

@section('content')

<section class="hero p-4 p-md-5 mb-4">
    <span class="text-uppercase small text-info fw-bold">
        CineBook Cinema
    </span>

    <h1 class="display-5 fw-bold mt-2">
        Chọn phim hay. Đặt ghế ngay.
    </h1>

    <p class="text-secondary mb-0">
        Khám phá những bộ phim đang chiếu tại rạp.
    </p>
</section>

{{-- Form tìm kiếm và chọn tag --}}
<form method="GET" action="{{ route('movies.index') }}"
    class="row g-2 mb-4">

    <div class="col-md-7">
        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            class="form-control"
            placeholder="Tìm theo tên phim...">
    </div>

    {{-- Nút chọn tag --}}
    <div class="col-md-3 dropdown d-grid">

        <button
            type="button"
            class="btn btn-outline-primary dropdown-toggle"
            data-bs-toggle="dropdown"
            aria-expanded="false">
            {{ request('tag') ?: 'Chọn tag phim' }}
        </button>

        <ul class="dropdown-menu w-100">

            <li>
                <a class="dropdown-item"
                    href="{{ route('movies.index', ['q' => request('q')]) }}">
                    Tất cả tag
                </a>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            @foreach($availableTags as $tag)
            <li>
                <a class="dropdown-item"
                    href="{{ route('movies.index', [
                           'q' => request('q'),
                           'tag' => $tag
                       ]) }}">
                    {{ $tag }}
                </a>
            </li>
            @endforeach

        </ul>
    </div>

    <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary">
            Tìm phim
        </button>
    </div>

</form>

{{-- Danh sách phim --}}
<div class="d-flex justify-content-between mb-3">

    <h2 class="h4">Phim đang chiếu</h2>

    <span class="text-secondary small">
        {{ $movies->total() }} kết quả
    </span>

</div>

<div class="row g-4">

    @forelse($movies as $movie)

    <div class="col-6 col-md-4 col-lg-3">

        <div class="movie-card h-100">

            <div class="poster-placeholder">
                🎬
            </div>

            <div class="p-3">

                <div class="mb-2">

                    <span class="badge text-bg-primary">
                        {{ $movie->genre }}
                    </span>

                    @foreach($movie->tags ?? [] as $tag)
                    <span class="badge text-bg-secondary mb-1">
                        {{ $tag }}
                    </span>
                    @endforeach

                </div>

                <h3 class="h6">
                    {{ $movie->title }}
                </h3>

                <p class="small text-secondary">
                    {{ $movie->duration }} phút
                </p>

                <a
                    class="btn btn-sm btn-primary w-100"
                    href="{{ route('movies.show', $movie) }}">
                    Chi tiết & suất chiếu
                </a>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12">
        <div class="alert alert-info">
            Chưa có phim phù hợp.
        </div>
    </div>

    @endforelse

</div>

{{-- Phân trang --}}
<div class="mt-4">
    {{ $movies->links() }}
</div>

@endsection