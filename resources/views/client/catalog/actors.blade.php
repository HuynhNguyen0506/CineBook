@extends('layouts.client')

@section('title', 'Diễn viên - CineBook')

@section('content')
<div class="site-container py-4">
    <header class="page-intro">
        <div class="section-eyebrow">CineBook</div>
        <h1>Diễn viên</h1>
        <p class="mb-0">Tổng Hợp Thông Tin, Tiểu Sử Diễn Viên Hot Nhất Hiện Nay</p>
    </header>

    <form method="GET" action="{{ route('actors.index') }}" class="filter-panel row g-2">
        <div class="col-12 col-md-9">
            <label class="visually-hidden" for="actor-search">Tìm diễn viên</label>
            <input id="actor-search" type="search" name="q" value="{{ request('q') }}"
                class="form-control" placeholder="Nhập tên diễn viên">
        </div>
        <div class="col-12 col-md-3">
            <button type="submit" class="btn btn-primary w-100">Tìm diễn viên</button>
        </div>
    </form>

    <div class="row g-3 g-lg-4">
        @forelse($actors as $actor)
            <div class="col-12 col-md-6 col-lg-4">
                <a
                    class="content-panel d-block h-100 text-reset text-decoration-none"
                    href="{{ route('actors.show', ['actor' => $actor['name']]) }}"
                    aria-label="Xem phim của diễn viên {{ $actor['name'] }}"
                >
                    <h2 class="h5 fw-bold">{{ $actor['name'] }}</h2>
                    <p class="text-secondary small">
                        {{ $actor['movies']->implode(', ') }}
                    </p>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="content-panel text-center py-5">
                    <h2 class="h5 fw-bold">Chưa tìm thấy diễn viên</h2>
                    <p class="text-secondary mb-0">Thử tên khác hoặc quay lại sau.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $actors->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
