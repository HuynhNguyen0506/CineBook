@extends('layouts.client')

@section('title', 'Lịch chiếu - CineBook')

@section('content')
<div class="site-container py-4">
    <div class="showtimes-layout">
        <aside class="cinema-sidebar" aria-label="Danh sách rạp chiếu">
            <label class="cinema-search">
                <span class="visually-hidden">Tìm theo tên rạp</span>
                <input type="search" class="form-control" placeholder="Tìm theo tên rạp ..." data-cinema-search>
                <span aria-hidden="true">⌕</span>
            </label>

            <nav class="cinema-sidebar-list" aria-label="Chọn rạp" data-cinema-list>
                @foreach($cinemas as $cinema)
                    @php($isSelectedCinema = $selectedCinema && $selectedCinema->id === $cinema->id)
                    <a
                        class="cinema-sidebar-item {{ $isSelectedCinema ? 'active' : '' }}"
                        href="{{ route('showtimes.index', ['cinema_id' => $cinema->id, 'date' => $selectedDate->format('Y-m-d')]) }}"
                        data-cinema-option
                        data-cinema-name="{{ mb_strtolower($cinema->name . ' ' . ($cinema->city ?? '')) }}"
                        @if($isSelectedCinema) aria-current="page" @endif
                        @if($loop->index >= 7 && !$isSelectedCinema) hidden @endif
                    >
                        <img class="cinema-sidebar-logo" src="{{ asset('images/cinebook-icon.svg') }}" alt="">
                        <span class="cinema-sidebar-name">{{ $cinema->name }}</span>
                        <span class="cinema-sidebar-arrow" aria-hidden="true">›</span>
                    </a>
                @endforeach
            </nav>

            <p class="cinema-sidebar-empty" data-cinema-empty hidden>Không tìm thấy rạp phù hợp.</p>
            @if($cinemas->count() > 7)
                <button class="cinema-show-more" type="button" data-cinema-more>
                    Xem thêm
                </button>
            @endif
        </aside>

        <section class="showtimes-results">
            @if($selectedCinema)
                @php($cinemaAddress = trim((string) $selectedCinema->address))
                @php($showCinemaCity = $selectedCinema->city && !str_contains(mb_strtolower($cinemaAddress), mb_strtolower($selectedCinema->city)))
                @php($mapAddress = trim($cinemaAddress . ($showCinemaCity ? ' ' . $selectedCinema->city : '')))
                <header class="selected-cinema-header">
                    <img class="cinema-sidebar-logo" src="{{ asset('images/cinebook-icon.svg') }}" alt="">
                    <div class="selected-cinema-info">
                        <h1>Lịch chiếu phim {{ $selectedCinema->name }}</h1>
                        @if($selectedCinema->address || $selectedCinema->city)
                            <p>{{ $cinemaAddress }}{{ $showCinemaCity ? ', ' . $selectedCinema->city : '' }}</p>
                        @endif
                    </div>
                    @if($selectedCinema->address || $selectedCinema->city)
                        <a
                            class="selected-cinema-map"
                            href="https://www.google.com/maps/search/?api=1&query={{ urlencode($mapAddress) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >Bản đồ</a>
                    @endif
                </header>

                <nav class="showtime-date-strip" aria-label="Chọn ngày chiếu" data-showtime-date-filter>
                    @foreach($dateOptions as $option)
                        <a
                            class="showtime-date-option {{ $option['is_selected'] ? 'active' : '' }}"
                            href="{{ route('showtimes.index', ['cinema_id' => $selectedCinema->id, 'date' => $option['date']->format('Y-m-d')]) }}"
                            @if($option['is_selected']) aria-current="date" @endif
                        >
                            <strong>{{ $option['date']->format('j') }}</strong>
                            <span>{{ $option['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <section class="movie-showtime-list" aria-label="Phim đang chiếu">
                    @forelse($movies as $movie)
                        @php($screenTypes = $movie->showtimes->map(fn ($showtime) => $showtime->screen->screen_type)->filter()->unique()->values())
                        <article class="movie-showtime-card">
                            <a class="movie-showtime-poster-link" href="{{ route('movies.show', $movie) }}" aria-label="Xem phim {{ $movie->title }}">
                                @if($movie->poster_path)
                                    <img src="{{ asset($movie->poster_path) }}" alt="Poster {{ $movie->title }}"
                                        class="movie-showtime-poster" loading="lazy">
                                @else
                                    <div class="movie-showtime-poster poster-placeholder">{{ $movie->title }}</div>
                                @endif
                            </a>

                            <div class="movie-showtime-content">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    @if($movie->age_rating_label)
                                        <span class="badge text-bg-danger">{{ $movie->age_rating_label }}</span>
                                    @endif
                                    <a class="movie-showtime-title" href="{{ route('movies.show', $movie) }}">{{ $movie->title }}</a>
                                </div>
                                @if($movie->genre)
                                    <p class="text-secondary mb-2 mt-1">{{ $movie->genre }}</p>
                                @endif
                                @if($screenTypes->isNotEmpty() || $movie->language)
                                    <p class="movie-showtime-format">
                                        {{ $screenTypes->implode(', ') }}
                                        @if($screenTypes->isNotEmpty() && $movie->language) · @endif
                                        {{ $movie->language }}
                                    </p>
                                @endif

                                <div class="movie-showtime-slots" aria-label="Chọn giờ chiếu phim {{ $movie->title }}">
                                    @foreach($movie->showtimes as $showtime)
                                        <a
                                            class="movie-showtime-slot"
                                            href="{{ route('booking.seats', $showtime) }}"
                                            aria-label="Chọn suất chiếu {{ $showtime->start_at->format('d/m/Y H:i') }} đến {{ $showtime->end_at->format('H:i') }}"
                                        >
                                            <strong>{{ $showtime->start_at->format('H:i') }} ~ {{ $showtime->end_at->format('H:i') }}</strong>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="content-panel text-center py-5">
                            <h2 class="h5 fw-bold">Chưa có suất chiếu trong ngày này</h2>
                            <p class="text-secondary mb-0">Hãy chọn ngày khác hoặc quay lại sau.</p>
                        </div>
                    @endforelse
                    <div class="movie-showtime-pagination">{{ $movies->links('pagination::bootstrap-5') }}</div>
                </section>
            @else
                <div class="content-panel text-center py-5">
                    <h1 class="h4 fw-bold">Chưa có rạp chiếu đang hoạt động</h1>
                    <p class="text-secondary mb-0">Danh sách rạp sẽ được cập nhật sớm.</p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
