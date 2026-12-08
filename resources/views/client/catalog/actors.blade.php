@extends('layouts.client')

@section('title', 'Diễn viên - CineBook')

@section('content')
<div class="site-container py-4">
    <header class="actor-hero">
        <h1>Tổng Hợp Thông Tin Diễn Viên</h1>
        <p class="mb-0">Danh sách diễn viên và các phim đang có trên CineBook. Chọn một diễn viên để xem phim họ tham gia.</p>
    </header>

    <form method="GET" action="{{ route('actors.index') }}" class="actor-toolbar">
        <label class="visually-hidden" for="actor-search">Tìm diễn viên</label>
        <div class="actor-search">
            <span aria-hidden="true">⌕</span>
            <input id="actor-search" type="search" name="q" value="{{ request('q') }}"
                placeholder="Tìm nghệ sĩ theo tên...">
        </div>
        <button type="submit" class="btn btn-primary">Tìm</button>
        <div class="actor-count">
            Hiển thị <strong>{{ $actors->count() }}</strong>/{{ $actors->total() }} nghệ sĩ
        </div>
    </form>

    <div class="actor-grid">
        @forelse($actors as $actor)
            <a class="actor-card" href="{{ route('actors.show', ['actor' => $actor['name']]) }}"
               aria-label="Xem phim của diễn viên {{ $actor['name'] }}">
                <div class="actor-photo">
                    @if($actor['photo'])
                        <img src="{{ $actor['photo'] }}" alt="{{ $actor['name'] }}" loading="lazy">
                    @else
                        <span class="actor-initials" aria-hidden="true">
                            {{ collect(explode(' ', $actor['name']))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}
                        </span>
                    @endif
                </div>
                <div class="actor-name">{{ $actor['name'] }}</div>
                <div class="actor-meta">
                    <span>Diễn viên</span>
                    <span>{{ $actor['movies']->count() }} phim</span>
                </div>
            </a>
        @empty
            <div class="content-panel text-center py-5 actor-empty">
                <h2 class="h5 fw-bold">Chưa tìm thấy diễn viên</h2>
                <p class="text-secondary mb-0">Thử tên khác hoặc quay lại sau.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $actors->links('pagination::bootstrap-5') }}</div>
</div>
@endsection