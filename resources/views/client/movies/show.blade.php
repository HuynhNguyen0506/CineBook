@extends('layouts.client')

@section('title', $movie->title . ' - CineBook')

@section('content')
<div class="site-container py-4">
    <a href="{{ route('movies.index') }}" class="small fw-semibold">← Quay lại danh sách phim</a>

    <section class="movie-detail mt-3">
        <div class="row g-4 g-lg-5">
            <div class="col-sm-5 col-lg-4">
                @if($movie->poster_path)
                    <img
                        src="{{ asset($movie->poster_path) }}"
                        class="movie-detail-poster"
                        alt="Poster {{ $movie->title }}"
                    >
                @else
                    <div class="poster-placeholder rounded-4">{{ $movie->title }}</div>
                @endif
            </div>
            <div class="col-lg-8">
                <span class="badge-soft mb-2">{{ $movie->genre }}</span>
                <h1 class="mt-2 mb-2">{{ $movie->title }}</h1>
                <div class="detail-facts">
                    <span class="detail-fact">⏱ {{ $movie->duration_minutes }} phút</span>
                    @if($movie->language)
                        <span class="detail-fact">🗣 {{ $movie->language }}</span>
                    @endif
                    @if($movie->release_date)
                        <span class="detail-fact">📅 Khởi chiếu {{ $movie->release_date->format('d/m/Y') }}</span>
                    @endif
                    @if($averageRating)
                        <span class="detail-fact">⭐ {{ number_format($averageRating, 1) }}/5</span>
                    @endif
                </div>
                @if($movie->director)
                    <p class="mb-2"><strong>Đạo diễn:</strong> {{ $movie->director }}</p>
                @endif
                @if($movie->cast_members)
                    <p class="mb-3"><strong>Diễn viên:</strong> {{ implode(', ', $movie->cast_members) }}</p>
                @endif
                @if($movie->description)
                    <p class="text-secondary lh-lg">{{ $movie->description }}</p>
                @endif
                @if($movie->trailer_url)
                    <button
                        type="button"
                        class="btn btn-outline-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#trailerModal"
                        data-trailer-src="{{ $movie->hasLocalTrailer() ? route('movies.trailer', basename($movie->trailer_url)) : $movie->trailer_url }}"
                        data-trailer-kind="{{ $movie->hasLocalTrailer() ? 'video' : 'embed' }}"
                    >
                        ▶ Xem trailer
                    </button>
                @endif
            </div>
        </div>

        @if($movie->showtimes->isNotEmpty())
            @php($firstShowtime = $movie->showtimes->first())
            <div class="movie-booking-layout mt-4" data-showtime-picker>
                <section id="showtimes" class="movie-showtimes">
                    <div class="section-eyebrow">Bước 1 · Chọn rạp và suất chiếu</div>
                    <div class="showtime-picker">
                        <div class="mb-3">
                            <div class="form-label">Rạp chiếu</div>
                            <div class="cinema-choice-list" role="group" aria-label="Chọn rạp chiếu">
                                @foreach($cinemas as $cinema)
                                    <button type="button"
                                        class="cinema-choice-button {{ $loop->first ? 'active' : '' }}"
                                        data-cinema-button
                                        data-cinema-id="{{ $cinema->id }}">
                                        <strong>{{ $cinema->name }}</strong>
                                        @if($cinema->city)
                                            <small>{{ $cinema->city }}</small>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <div class="form-label">Ngày, giờ và phòng chiếu</div>
                            <div class="showtime-choice-list" role="group" aria-label="Chọn suất chiếu">
                                @foreach($movie->showtimes as $showtime)
                                    <button type="button"
                                        class="showtime-choice-button {{ $loop->first ? 'active' : '' }}"
                                        data-showtime-button
                                        data-cinema-id="{{ $showtime->screen->cinema->id }}"
                                        data-showtime-url="{{ route('booking.seats', $showtime) }}">
                                        <strong>{{ $showtime->start_at->format('d/m · H:i') }}</strong>
                                        <small>{{ $showtime->screen->name }}</small>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <div class="showtime-picker-action movie-booking-action">
                            <p class="small text-secondary mb-0">Chọn rạp và suất chiếu trước, sau đó tiếp tục chọn chỗ ngồi.</p>
                            @auth
                                <button
                                    type="button"
                                    class="btn btn-primary px-4"
                                    data-booking-seat-button
                                    data-seat-url="{{ route('booking.seats', $firstShowtime) }}"
                                >
                                    Chọn ghế <span aria-hidden="true">→</span>
                                </button>
                            @else
                                <a class="btn btn-primary px-4" data-booking-link href="{{ route('login') }}">Đăng nhập để đặt vé <span aria-hidden="true">→</span></a>
                            @endauth
                        </div>
                    </div>
                </section>
            </div>
        @else
            <div id="showtimes" class="mt-4">
                <div class="section-eyebrow">Bước 1 · Chọn rạp và suất chiếu</div>
                <h2 class="h4 fw-bold">Bạn muốn xem phim ở đâu?</h2>
                <div class="content-panel text-secondary mt-3">Chưa có suất chiếu sắp tới cho phim này.</div>
            </div>
        @endif
    </section>

    <section class="content-panel mt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="section-eyebrow">Cộng đồng CineBook</div>
                <h2 class="h4 fw-bold mb-1">Đánh giá mới nhất</h2>
                <p class="text-secondary mb-0">
                    @if($averageRating)
                        Điểm trung bình: <strong>{{ number_format($averageRating, 1) }}/5</strong>
                    @else
                        Chưa có điểm đánh giá.
                    @endif
                </p>
            </div>
            <a class="btn btn-outline-primary btn-sm" href="{{ route('reviews.index') }}">Đánh giá phim khác</a>
        </div>

        <div class="mt-3">
            @if($latestReview)
                <article class="latest-review-card">
                    <div class="d-flex justify-content-between gap-3">
                        <strong>{{ $latestReview->user->name }}</strong>
                        <span class="text-nowrap text-warning fw-bold">
                            {{ $latestReview->rating }}/5 ★
                        </span>
                    </div>
                    <p class="mb-1 mt-2">{{ $latestReview->content }}</p>
                    <small class="text-secondary">
                        {{ $latestReview->created_at->format('d/m/Y') }}
                    </small>
                </article>
            @else
                <div class="py-4 text-secondary">Chưa có đánh giá được duyệt.</div>
            @endif
        </div>

        @auth
            <form method="POST" action="{{ route('reviews.store', $movie) }}" class="border-top pt-4 mt-4">
                @csrf
                <h3 class="h5 fw-bold">Chia sẻ cảm nhận của bạn</h3>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="rating" class="form-label">Điểm đánh giá</label>
                        <select id="rating" class="form-select" name="rating" required>
                            @for($rating = 5; $rating >= 1; $rating--)
                                <option value="{{ $rating }}">{{ $rating }} sao</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-9">
                        <label for="content" class="form-label">Nhận xét</label>
                        <textarea id="content" class="form-control" name="content" maxlength="1000" rows="3" required></textarea>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary">Gửi đánh giá</button>
                    </div>
                </div>
            </form>
        @else
            <p class="border-top pt-3 mt-4 mb-0"><a href="{{ route('login') }}">Đăng nhập</a> để gửi đánh giá.</p>
        @endauth
    </section>
</div>

@include('components.trailer-modal')

@auth
<div
    class="modal fade seat-selection-modal"
    id="seatSelectionModal"
    tabindex="-1"
    aria-labelledby="seatSelectionModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="section-eyebrow">Chọn ghế</div>
                    <h2 class="modal-title h4 mb-0" id="seatSelectionModalLabel">{{ $movie->title }}</h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body" data-seat-modal-body>
                <div class="text-center text-secondary py-5">Đang tải sơ đồ ghế...</div>
            </div>
        </div>
    </div>
</div>
@endauth
@endsection
