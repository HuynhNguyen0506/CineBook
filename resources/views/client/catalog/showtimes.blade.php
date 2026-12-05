@extends('layouts.client')

@section('title', 'Lịch chiếu - CineBook')

@section('content')
<div class="site-container py-4">
    <header class="page-intro">
        <div class="section-eyebrow">CineBook</div>
        <h1>Lịch chiếu phim</h1>
        <p class="mb-0">Chọn rạp và thứ trong tuần để tìm suất chiếu phù hợp.</p>
    </header>

    <form method="GET" action="{{ route('showtimes.index') }}" class="filter-panel row g-3 align-items-end">
        <div class="col-12">
            <span class="form-label fw-semibold d-block mb-2">Thứ trong tuần</span>
            <div class="d-flex flex-wrap gap-2" role="group" aria-label="Lọc lịch chiếu theo thứ" data-weekday-filter>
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
        <div class="col-12 col-md-5">
            <label for="showtime-cinema" class="form-label fw-semibold">Rạp chiếu</label>
            <select id="showtime-cinema" name="cinema_id" class="form-select">
                <option value="">Tất cả rạp</option>
                @foreach($cinemas as $cinema)
                    <option value="{{ $cinema->id }}" @selected((string) request('cinema_id') === (string) $cinema->id)>
                        {{ $cinema->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-2">
            <button type="submit" class="btn btn-primary w-100">Lọc rạp</button>
        </div>
    </form>

    <section class="row g-3 g-lg-4" aria-label="Các suất chiếu">
        @forelse($showtimes as $showtime)
            <div class="col-12 col-md-6 col-xl-4">
                <article class="showtime-card h-100 flex-column align-items-stretch">
                    <div class="d-flex align-items-center gap-3">
                        @if($showtime->movie->poster_path)
                            <img src="{{ asset($showtime->movie->poster_path) }}" alt="Poster {{ $showtime->movie->title }}"
                                class="movie-poster" style="width:72px; aspect-ratio:.74; border-radius:8px" loading="lazy">
                        @endif
                        <div>
                            <a class="fw-bold" href="{{ route('movies.show', $showtime->movie) }}">
                                {{ $showtime->movie->title }}
                            </a>
                            <div class="text-secondary small mt-1">
                                {{ $showtime->screen->cinema->name }} · {{ $showtime->screen->name }}
                            </div>
                            <div class="small mt-1">{{ $showtime->start_at->format('d/m/Y · H:i') }}</div>
                        </div>
                    </div>
                    <a class="btn btn-outline-primary btn-sm flex-shrink-0 mt-3"
                        href="{{ route('movies.show', $showtime->movie) }}#showtimes">Chọn vé</a>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="content-panel text-center py-5">
                <h2 class="h5 fw-bold">Chưa có suất chiếu phù hợp</h2>
                <p class="text-secondary mb-0">Hãy thử chọn ngày khác hoặc xem lại sau.</p>
                </div>
            </div>
        @endforelse
    </section>

    <div class="mt-4">{{ $showtimes->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
