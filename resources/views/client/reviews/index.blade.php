@extends('layouts.client')

@section('title', 'Đánh giá của khán giả - CineBook')

@section('content')
<div class="site-container review-page">
    <section class="review-hero" aria-labelledby="review-hero-title">
        <div class="review-hero-content">
            <h1 id="review-hero-title">Góc nhìn khán giả</h1>
            <p>
                Khám phá những cảm nhận chân thật sau mỗi suất chiếu và tìm bộ phim tiếp theo dành cho bạn.
            </p>
            </div>

        <div class="review-hero-posters" aria-hidden="true">
            @foreach ($reviews->take(3) as $review)
                <div class="review-hero-poster review-hero-poster-{{ $loop->iteration }}">
                    @if ($review->movie->poster_path)
                        <img src="{{ asset($review->movie->poster_path) }}" alt="" loading="lazy">
                    @else
                        <span>{{ $review->movie->title }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <section id="reviews-list" class="review-section" aria-labelledby="reviews-heading">
        <div class="review-section-heading">
            <div>
                <span class="section-eyebrow">CẢM NHẬN SAU MÀN ẢNH</span>
                <h2 id="reviews-heading">Bình luận nổi bật</h2>
            </div>
            <span class="review-total">{{ $reviews->total() }} phim được đánh giá</span>
        </div>

        @if ($reviews->isNotEmpty())
            <div class="review-grid">
                @foreach ($reviews as $review)
                    <article class="review-card">
                        <a
                            class="review-card-cover"
                            href="{{ route('movies.show', $review->movie) }}"
                            aria-label="Xem phim {{ $review->movie->title }}"
                        >
                            @if ($review->movie->poster_path)
                                <img
                                    src="{{ asset($review->movie->poster_path) }}"
                                    alt=""
                                    loading="lazy"
                                >
                            @else
                                <span class="review-card-cover-placeholder">{{ $review->movie->title }}</span>
                            @endif
                            <span class="review-card-rating">
                                <span aria-hidden="true">★</span> {{ $review->rating }}/5
                            </span>
                            <span class="review-card-movie">
                                <span>{{ $review->movie->genre ?: 'Phim điện ảnh' }}</span>
                                <strong>{{ $review->movie->title }}</strong>
                            </span>
                        </a>

                        <div class="review-card-body">
                            <blockquote class="review-card-quote">{{ $review->content }}</blockquote>

                            <div class="review-card-byline">
                                <span class="review-avatar" aria-hidden="true">
                                    {{ \Illuminate\Support\Str::of($review->user->name)->substr(0, 1)->upper() }}
                                </span>
                                <span class="review-reviewer">{{ $review->user->name }}</span>
                                <time datetime="{{ $review->created_at->toDateString() }}">
                                    {{ $review->created_at->format('d/m/Y') }}
                                </time>
                            </div>

                            <a class="review-card-link" href="{{ route('movies.show', $review->movie) }}">
                                Xem phim <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="review-empty">
                <span aria-hidden="true">✦</span>
                <h3>Chưa có đánh giá được duyệt</h3>
                <p>Đánh giá mới sẽ xuất hiện tại đây sau khi được duyệt.</p>
            </div>
        @endif

            <div class="reviews-pagination mt-4">
                {{ $reviews->links('pagination::bootstrap-5') }}
            </div>
        
    </section>
</div>
@endsection
