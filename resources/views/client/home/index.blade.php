@extends('layouts.client')

@section('title', 'CineBook - Đặt vé xem phim')

@section('content')
    <div class="site-container py-4 py-lg-5">
        @if ($latestMovies->isNotEmpty())
            <section
                id="latestMoviesCarousel"
                class="carousel slide cinema-carousel"
                data-bs-ride="carousel"
                data-bs-interval="6000"
                data-bs-pause="hover"
                aria-label="Bốn phim mới nhất"
            >
                <div class="carousel-indicators">
                    @foreach ($latestMovies as $movie)
                        <button
                            type="button"
                            data-bs-target="#latestMoviesCarousel"
                            data-bs-slide-to="{{ $loop->index }}"
                            class="{{ $loop->first ? 'active' : '' }}"
                            @if ($loop->first) aria-current="true" @endif
                            aria-label="Phim {{ $loop->iteration }}"
                        ></button>
                    @endforeach
                </div>

                <div class="carousel-inner">
                    @foreach ($latestMovies as $movie)
                        @php
                            $nextShowtime = $movie->showtimes->first();
                        @endphp

                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                            <article class="hero-slide">
                                <div class="hero-slide-content">
                                    <div class="hero-brand-lockup">
                                        <span class="hero-kicker">🎬 Phim mới đang chiếu</span>
                                    </div>
                                    <div class="hero-slide-status">
                                        {{ $movie->isCurrentlyShowing() ? 'ĐANG CHIẾU' : 'SẮP CHIẾU' }}
                                    </div>

                                    <h1>{{ $movie->title }}</h1>

                                    <div class="hero-slide-facts">
                                        @if ($movie->genre)
                                            <span>{{ $movie->genre }}</span>
                                        @endif

                                        @if ($movie->duration_minutes)
                                            <span>{{ $movie->duration_minutes }} phút</span>
                                        @endif

                                        @if ($nextShowtime)
                                            <span>Suất chiếu {{ $nextShowtime->start_at->format('d/m/Y H:i') }}</span>
                                        @endif
                                    </div>

                                    <p>
                                        {{ \Illuminate\Support\Str::limit(
                                            $movie->description ?: 'Khám phá bộ phim mới và chọn suất chiếu phù hợp tại CineBook.',
                                            170
                                        ) }}
                                    </p>

                                    <div class="d-flex flex-wrap gap-2 mt-4">
                                        <a
                                            class="btn hero-booking-cta px-4"
                                            href="{{ route('movies.show', $movie) }}#showtimes"
                                        >
                                            Đặt vé ngay
                                        </a>
                                    </div>
                                </div>

                                @if ($movie->poster_path)
                                    <img
                                        class="hero-slide-poster"
                                        src="{{ asset($movie->poster_path) }}"
                                        alt="Poster {{ $movie->title }}"
                                        @if (! $loop->first) loading="lazy" @endif
                                    >
                                @else
                                    <div class="hero-slide-poster hero-slide-poster-empty" aria-hidden="true">CINEBOOK</div>
                                @endif
                            </article>
                        </div>
                    @endforeach
                </div>

                @if ($latestMovies->count() > 1)
                    <button
                        class="carousel-control-prev"
                        type="button"
                        data-bs-target="#latestMoviesCarousel"
                        data-bs-slide="prev"
                        aria-label="Phim trước"
                    >
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button
                        class="carousel-control-next"
                        type="button"
                        data-bs-target="#latestMoviesCarousel"
                        data-bs-slide="next"
                        aria-label="Phim tiếp theo"
                    >
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                @endif
            </section>
        @else
            <section class="home-hero">
                <div class="hero-copy">
                    <div class="hero-brand-lockup">
                        <img
                            class="hero-brand-logo"
                            src="{{ asset('images/cinebook-icon.svg') }}"
                            alt="CineBook"
                            width="48"
                            height="48"
                        >

                        <span class="hero-kicker">🎬 Rạp chiếu trong tầm tay</span>
                    </div>

                    <h1 class="mt-3">Một chạm chọn phim.<br>Chọn chỗ đẹp, đi xem thôi!</h1>
                    <p class="mt-3 mb-4">Phim mới sẽ sớm xuất hiện. Khám phá lịch chiếu và tìm bộ phim phù hợp với bạn.</p>
                </div>
            </section>
        @endif



        @php
            $movieSections = [
                [
                    'id' => 'currently-showing-heading',
                    'title' => 'Phim đang chiếu',
                    'movies' => $currentlyShowingMovies,
                ],
                [
                    'id' => 'romance-heading',
                    'title' => 'Phim tình cảm',
                    'movies' => $romanceMovies,
                ],
                [
                    'id' => 'drama-heading',
                    'title' => 'Phim chính kịch',
                    'movies' => $dramaMovies,
                ],
            ];
        @endphp

        <section class="home-movie-catalog" aria-label="Danh mục phim">
            <nav
                class="home-movie-category-nav"
                aria-label="Đi nhanh đến danh mục phim"
            >
                @foreach ($movieSections as $section)
                    <a href="#{{ $section['id'] }}">{{ $section['title'] }}</a>
                @endforeach
                <a class="home-movie-all-link" href="{{ route('movies.index') }}">
                    Tất cả phim <span aria-hidden="true">→</span>
                </a>
            </nav>

            @foreach ($movieSections as $section)
                <section
                    class="home-movie-section"
                    aria-labelledby="{{ $section['id'] }}"
                >
                    <div class="section-heading">
                        <h2 id="{{ $section['id'] }}">{{ $section['title'] }}</h2>
                    </div>

                    @if ($section['movies']->isNotEmpty())
                        <div class="home-movie-grid">
                            @foreach ($section['movies'] as $movie)
                                <article class="movie-card home-movie-card d-flex flex-column">
                                    <div class="home-movie-poster">
                                        <a
                                            class="movie-poster-link"
                                            href="{{ route('movies.show', $movie) }}"
                                        >
                                            @if ($movie->poster_path)
                                                <img
                                                    src="{{ asset($movie->poster_path) }}"
                                                    class="movie-poster"
                                                    alt="Poster {{ $movie->title }}"
                                                    loading="lazy"
                                                >
                                            @else
                                                <div class="poster-placeholder">{{ $movie->title }}</div>
                                            @endif

                                            @if ($movie->age_rating_label)
                                                <span
                                                    class="movie-age-badge movie-age-badge-{{ $movie->age_rating_tone }}"
                                                    aria-hidden="true"
                                                >
                                                    {{ $movie->age_rating_label }}
                                                </span>
                                            @endif
                                        </a>

                                        @if ($movie->trailer_url)
                                            <button
                                                type="button"
                                                class="home-movie-play"
                                                data-bs-toggle="modal"
                                                data-bs-target="#trailerModal"
                                                data-trailer-src="{{ $movie->hasLocalTrailer() ? route('movies.trailer', basename($movie->trailer_url)) : $movie->trailer_url }}"
                                                data-trailer-kind="{{ $movie->hasLocalTrailer() ? 'video' : 'embed' }}"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M8 5v14l11-7z" fill="currentColor"></path>
                                                </svg>
                                                <span class="visually-hidden">Phát trailer {{ $movie->title }}</span>
                                            </button>
                                        @else
                                            <a class="home-movie-play" href="{{ route('movies.show', $movie) }}">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M8 5v14l11-7z" fill="currentColor"></path>
                                                </svg>
                                                <span class="visually-hidden">Xem thông tin phim {{ $movie->title }}</span>
                                            </a>
                                        @endif
                                    </div>

                                    <div class="movie-card-body home-movie-card-body d-flex flex-column flex-grow-1">
                                        <div class="movie-rating">
                                            <span aria-hidden="true">★</span>
                                            @if ($movie->approved_reviews_avg_rating !== null)
                                                {{ number_format($movie->approved_reviews_avg_rating, 1) }}/5
                                            @else
                                                <span class="movie-rating-empty">Chưa đánh giá</span>
                                            @endif
                                        </div>

                                        <h3 class="movie-title">
                                            <a href="{{ route('movies.show', $movie) }}">{{ $movie->title }}</a>
                                        </h3>

                                        <p class="movie-meta mb-2">
                                            {{ $movie->genre ?: 'Chưa cập nhật thể loại' }}
                                            @if ($movie->duration_minutes)
                                                · {{ $movie->duration_minutes }} phút
                                            @endif
                                        </p>

                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="text-secondary mb-0">Hiện chưa có phim phù hợp.</p>
                    @endif
                </section>
            @endforeach
        </section>
    </div>
    @include('components.trailer-modal')
@endsection
