@extends('layouts.client')

@section('title', 'Khám phá phim - CineBook')

@section('content')
<div class="site-container">
    <br>

    @php($filtersWithoutGenre = request()->only(['q', 'language', 'date', 'weekday', 'city']))
    <div class="movies-layout movie-filter-open" data-movies-layout>
        <aside class="movie-filter-column" aria-label="Bộ lọc phim">
            <section class="movie-filter-disclosure">
                <div class="movie-filter-header">
                    <span class="section-eyebrow d-block">Tìm kiếm</span>
                    <strong>Lọc phim</strong>
                </div>
                <div class="filter-panel movie-filter-panel">
                    <form method="GET" action="{{ route('movies.index') }}">
                        <input type="hidden" name="genre" value="{{ request('genre') }}">

                        <div class="mb-3">
                            <label for="movie-search" class="form-label small fw-semibold">Tên phim</label>
                            <input
                                id="movie-search"
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                class="form-control"
                                placeholder="Tên phim, diễn viên..."
                            >
                        </div>
                        <div class="mb-3">
                            <label for="language" class="form-label small fw-semibold">Ngôn ngữ</label>
                            <select id="language" name="language" class="form-select">
                                <option value="">Tất cả ngôn ngữ</option>
                                @foreach($availableLanguages as $language)
                                    <option value="{{ $language }}" @selected(request('language') === $language)>
                                        {{ $language }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <span class="form-label small fw-semibold d-block mb-2">Thứ trong tuần</span>
                            <div class="d-flex flex-wrap gap-2" role="group" aria-label="Lọc phim theo thứ" data-movie-weekday-filter>
                                <button
                                    type="submit"
                                    name="weekday"
                                    value=""
                                    class="btn btn-sm {{ request()->filled('weekday') ? 'btn-outline-primary' : 'btn-primary' }}"
                                    aria-pressed="{{ request()->filled('weekday') ? 'false' : 'true' }}"
                                >
                                    Tất cả
                                </button>
                                @foreach($weekdays as $weekday => $label)
                                    <button
                                        type="submit"
                                        name="weekday"
                                        value="{{ $weekday }}"
                                        class="btn btn-sm {{ (string) request('weekday') === (string) $weekday ? 'btn-primary' : 'btn-outline-primary' }}"
                                        aria-pressed="{{ (string) request('weekday') === (string) $weekday ? 'true' : 'false' }}"
                                    >
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="city" class="form-label small fw-semibold">Thành phố</label>
                            <select id="city" name="city" class="form-select">
                                <option value="">Tất cả thành phố</option>
                                @foreach($availableCities as $city)
                                    <option value="{{ $city }}" @selected(request('city') === $city)>
                                        {{ $city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Áp dụng bộ lọc</button>
                        @if(request()->hasAny(['q', 'genre', 'language', 'date', 'weekday', 'city']))
                            <a class="btn btn-link w-100 mt-1" href="{{ route('movies.index') }}">Xóa bộ lọc</a>
                        @endif
                    </form>

                    <hr class="filter-divider">

                    <div class="section-eyebrow">Khám phá theo gu</div>
                    <h3 class="h6 fw-bold mb-3">Thể loại phim</h3>
                    <nav class="movie-genre-tags" aria-label="Lọc theo thể loại">
                        <a
                            class="movie-genre-tag {{ request('genre') ? '' : 'active' }}"
                            href="{{ route('movies.index', $filtersWithoutGenre) }}"
                            @if(!request('genre')) aria-current="true" @endif
                        >
                            Tất cả
                        </a>
                        @foreach($availableGenres as $genre)
                            <a
                                class="movie-genre-tag {{ request('genre') === $genre ? 'active' : '' }}"
                                href="{{ route('movies.index', array_merge($filtersWithoutGenre, ['genre' => $genre])) }}"
                                @if(request('genre') === $genre) aria-current="true" @endif
                            >
                                {{ $genre }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </section>
        </aside>

        <section class="movie-results-column" aria-labelledby="movie-results-heading">
            <div class="section-heading movies-results-heading">
                <div>
                    <div class="section-eyebrow">Dành cho bạn</div>
                    <h2 id="movie-results-heading">Danh sách phim</h2>
                </div>
                <span class="text-secondary small">{{ $movies->total() }} kết quả</span>
            </div>

            <div class="row g-3 g-lg-4">
                @forelse($movies as $movie)
                    <div class="col-6 col-md-4 col-xl-3">
                        <article class="movie-card">
                            <a
                                class="movie-poster-link"
                                href="{{ route('movies.show', $movie) }}"
                                aria-label="Xem {{ $movie->title }}"
                            >
                                @if($movie->poster_path)
                                    <img
                                        src="{{ asset($movie->poster_path) }}"
                                        class="movie-poster"
                                        alt="Poster {{ $movie->title }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="poster-placeholder">{{ $movie->title }}</div>
                                @endif
                                @if($movie->age_rating_label)
                                    <span
                                        class="movie-age-badge movie-age-badge-{{ $movie->age_rating_tone }}"
                                        aria-hidden="true"
                                    >
                                        {{ $movie->age_rating_label }}
                                    </span>
                                @endif
                            </a>
                            <div class="movie-card-body">
                                <span class="badge-soft {{ $movie->isCurrentlyShowing() ? '' : 'badge-coral' }}">{{ $movie->isCurrentlyShowing() ? 'Đang chiếu' : 'Sắp chiếu' }}</span>
                                <h3 class="movie-title">{{ $movie->title }}</h3>
                                <p class="movie-meta mb-3">{{ $movie->genre }} · {{ $movie->duration_minutes }} phút</p>
                                <a
                                    class="btn btn-primary btn-sm w-100"
                                    href="{{ route('movies.show', $movie) }}"
                                >
                                    Xem suất chiếu
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="content-panel text-center py-5">
                            <div class="fs-1 mb-2">🎞️</div>
                            <h3 class="h5 fw-bold">Chưa tìm thấy phim phù hợp</h3>
                            <p class="text-secondary mb-0">Thử thay đổi từ khóa hoặc bộ lọc của bạn.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="movies-pagination mt-4">
                {{ $movies->links('pagination::bootstrap-5') }}
            </div>
        </section>
    </div>
</div>
@endsection
