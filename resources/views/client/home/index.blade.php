@extends('layouts.client')

@section('title', 'CineBook - Đặt vé xem phim')

@section('content')
    <div class="site-container py-4 py-lg-5">
        @if($latestMovies->isNotEmpty())
            <section id="latestMoviesCarousel" class="carousel slide cinema-carousel"
                data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="hover"
                aria-label="Bốn phim mới nhất">
                <div class="carousel-indicators">
                    @foreach($latestMovies as $movie)
                        <button type="button" data-bs-target="#latestMoviesCarousel" data-bs-slide-to="{{ $loop->index }}"
                            class="{{ $loop->first ? 'active' : '' }}" @if($loop->first) aria-current="true" @endif
                            aria-label="Phim {{ $loop->iteration }}"></button>
                    @endforeach
                </div>

                <div class="carousel-inner">
                    @foreach($latestMovies as $movie)
                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                            <article class="hero-slide">
                                <div class="hero-slide-content">
                                    <span class="hero-kicker">🎬 Phim mới nhất · {{ $loop->iteration }}/{{ $latestMovies->count() }}</span>
                                    <div class="hero-slide-status">{{ $movie->isCurrentlyShowing() ? 'ĐANG CHIẾU' : 'SẮP CHIẾU' }}</div>
                                    <h1>{{ $movie->title }}</h1>
                                    <div class="hero-slide-facts">
                                        @if($movie->genre)<span>{{ $movie->genre }}</span>@endif
                                        @if($movie->duration_minutes)<span>{{ $movie->duration_minutes }} phút</span>@endif
                                        @if($movie->release_date)<span>Khởi chiếu {{ $movie->release_date->format('d/m/Y') }}</span>@endif
                                    </div>
                                    <p>{{ \Illuminate\Support\Str::limit($movie->description ?: 'Khám phá bộ phim mới và chọn suất chiếu phù hợp tại CineBook.', 170) }}</p>
                                    <div class="d-flex flex-wrap gap-2 mt-4">
                                        <a class="btn btn-outline-light px-4" href="{{ route('movies.show', $movie) }}">Chi tiết phim</a>
                                        <a class="btn btn-primary px-4" href="{{ route('movies.show', $movie) }}#showtimes">Chọn rạp & suất chiếu <span aria-hidden="true">→</span></a>
                                    </div>
                                </div>

                                @if($movie->poster_path)
                                    <img class="hero-slide-poster" src="{{ asset($movie->poster_path) }}" alt="Poster {{ $movie->title }}" @if(!$loop->first) loading="lazy" @endif>
                                @else
                                    <div class="hero-slide-poster hero-slide-poster-empty" aria-hidden="true">CINEBOOK</div>
                                @endif
                            </article>
                        </div>
                    @endforeach
                </div>

                @if($latestMovies->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#latestMoviesCarousel" data-bs-slide="prev" aria-label="Phim trước">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#latestMoviesCarousel" data-bs-slide="next" aria-label="Phim tiếp theo">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                @endif
            </section>
        @else
            <section class="home-hero">
                <div class="hero-copy">
                    <span class="hero-kicker mb-3">🎬 Rạp chiếu trong tầm tay</span>
                    <h1 class="mt-3">Một chạm chọn phim.<br>Chọn chỗ đẹp, đi xem thôi!</h1>
                    <p class="mt-3 mb-4">Phim mới sẽ sớm xuất hiện. Khám phá lịch chiếu và tìm bộ phim phù hợp với bạn.</p>
                    <a class="btn btn-primary btn-lg px-4" href="{{ route('movies.index') }}">Khám phá phim <span aria-hidden="true">→</span></a>
                </div>
            </section>
        @endif

        <div class="feature-strip">
            <div class="feature-item"><span class="feature-icon">🍿</span><div><strong>Phim mới mỗi tuần</strong><small>Chọn phim hợp gu của bạn</small></div></div>
            <div class="feature-item"><span class="feature-icon">💺</span><div><strong>Chọn ghế yêu thích</strong><small>Sơ đồ ghế cập nhật trực quan</small></div></div>
            <div class="feature-item"><span class="feature-icon">🎟️</span><div><strong>Vé điện tử tiện lợi</strong><small>Lưu vé và xem lại bất cứ lúc nào</small></div></div>
        </div>

        <section class="content-panel mt-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="section-eyebrow">Sẵn sàng cho buổi xem phim tiếp theo?</div>
                <h2 class="h4 fw-bold mb-1">Tìm suất chiếu phù hợp với bạn</h2>
                <p class="text-secondary mb-0">Khám phá phim đang chiếu tại các rạp và đặt ghế chỉ trong vài bước.</p>
            </div>
            <a class="btn btn-primary px-4" href="{{ route('movies.index') }}">Xem tất cả phim</a>
        </section>
    </div>
@endsection
