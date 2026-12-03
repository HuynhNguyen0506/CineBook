@extends('layouts.client')

@section('title', 'Đánh giá của khán giả - CineBook')

@section('content')
<div class="site-container py-4">
    <br>
    <div class="row g-3 g-lg-4">
        @forelse($reviews as $review)
            <div class="col-12 col-md-6">
                <article class="review-movie-card h-100">
                    <div class="d-flex gap-3 align-items-start">
                        @if($review->movie->poster_path)
                            <img
                                class="movie-poster review-movie-poster"
                                src="{{ asset($review->movie->poster_path) }}"
                                alt="Poster {{ $review->movie->title }}"
                                loading="lazy"
                            >
                        @else
                            <div class="movie-poster poster-placeholder review-movie-poster">{{ $review->movie->title }}</div>
                        @endif
                        <div class="flex-grow-1 min-w-0">
                            <span class="badge-soft">{{ $review->movie->genre }}</span>
                            <h2 class="h5 fw-bold mt-2 mb-1">
                                <a
                                    class="review-movie-title"
                                    href="{{ route('movies.show', $review->movie) }}"
                                >
                                    {{ $review->movie->title }}
                                </a>
                            </h2>
                            <div class="small text-secondary">{{ $review->movie->duration_minutes }} phút · {{ $review->movie->language }}</div>
                            <span class="review-rating mt-2">
                                {{ $review->rating }}/5 <span aria-hidden="true">★</span>
                            </span>
                        </div>
                    </div>

                    <blockquote class="review-quote mb-3">
                        {{ $review->content }}
                    </blockquote>
                    <div class="review-byline">
                        <span>{{ $review->user->name }}</span>
                        <time datetime="{{ $review->created_at->toDateString() }}">
                            {{ $review->created_at->format('d/m/Y') }}
                        </time>
                    </div>
                    <a
                        class="btn btn-outline-primary btn-sm mt-3"
                        href="{{ route('movies.show', $review->movie) }}"
                    >
                        Xem phim & các suất chiếu
                    </a>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="content-panel text-center py-5">
                    <div class="fs-1 mb-2">⭐</div>
                    <h2 class="h5 fw-bold">Chưa có đánh giá được duyệt</h2>
                    <p class="text-secondary mb-0">Đánh giá mới sẽ xuất hiện tại đây sau khi được duyệt.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $reviews->links() }}
    </div>
</div>
@endsection
