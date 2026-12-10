@extends('layouts.client')

@section('title', $actorName . ' - Diễn viên - CineBook')

@section('content')
<div class="site-container py-4">
    <a href="{{ route('actors.index') }}" class="small fw-semibold">← Quay lại danh sách diễn viên</a>

    <header class="page-intro actor-detail-header mt-3">
        <div class="actor-detail-photo">
            @if($actorPhoto)
                <img src="{{ $actorPhoto }}" alt="{{ $actorName }}" loading="lazy">
            @else
                <span class="actor-detail-initials" aria-hidden="true">
                    {{ collect(explode(' ', $actorName))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}
                </span>
            @endif
        </div>
        <div class="actor-detail-info">
            <div class="section-eyebrow">Danh sách phim đã tham gia</div>
            <h1>{{ $actorName }}</h1>
            <p class="mb-0">{{ $movies->total() }} phim trong CineBook</p>
        </div>
    </header>

    <div class="row g-3 g-lg-4">
        @foreach($movies as $movie)
            <div class="col-12 col-md-6">
                <article class="content-panel h-100">
                    <div class="d-flex gap-3">
                        <a href="{{ route('movies.show', $movie) }}" class="flex-shrink-0" style="width:112px">
                            @if($movie->poster_path)
                                <img
                                    src="{{ asset($movie->poster_path) }}"
                                    class="movie-poster"
                                    style="border-radius:10px"
                                    alt="Poster {{ $movie->title }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="poster-placeholder" style="border-radius:10px">{{ $movie->title }}</div>
                            @endif
                        </a>
                        <div class="min-w-0">
                            <span class="badge-soft {{ $movie->isCurrentlyShowing() ? '' : 'badge-coral' }}">
                                {{ $movie->isCurrentlyShowing() ? 'Đang chiếu' : 'Sắp chiếu' }}
                            </span>
                            <h2 class="h5 fw-bold mt-2">
                                <a href="{{ route('movies.show', $movie) }}">{{ $movie->title }}</a>
                            </h2>
                            <p class="small text-secondary mb-2">
                                {{ $movie->genre ?: 'Chưa phân loại' }}
                                @if($movie->duration_minutes)
                                    · {{ $movie->duration_minutes }} phút
                                @endif
                            </p>
                            @if($movie->release_date)
                                <p class="small mb-2">Khởi chiếu: {{ $movie->release_date->format('d/m/Y') }}</p>
                            @endif
                        </div>
                    </div>

                    @if($movie->description)
                        <p class="text-secondary small mt-3 mb-2">{{ \Illuminate\Support\Str::limit($movie->description, 220) }}</p>
                    @endif
                    @if($movie->director)
                        <p class="small mb-3"><strong>Đạo diễn:</strong> {{ $movie->director }}</p>
                    @endif

                    <a class="btn btn-outline-primary btn-sm" href="{{ route('movies.show', $movie) }}">
                        Xem chi tiết phim
                    </a>
                </article>
            </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $movies->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
