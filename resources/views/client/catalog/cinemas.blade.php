@extends('layouts.client')

@section('title', 'Rạp chiếu - CineBook')

@section('content')
<div class="site-container py-4">
    <header class="page-intro">
        <div class="section-eyebrow">CineBook</div>
        <h1>Hệ thống rạp chiếu</h1>
        <p class="mb-0">Khám phá rạp và chọn suất chiếu phù hợp với bạn.</p>
    </header>

    <div class="row g-3 g-lg-4">
        @forelse($cinemas as $cinema)
            <div class="col-12 col-md-6">
                <article class="content-panel h-100">
                    <div class="section-eyebrow">{{ $cinema->city }}</div>
                    <h2 class="h5 fw-bold">{{ $cinema->name }}</h2>
                    <p class="text-secondary mb-2">{{ $cinema->address }}</p>
                    @if($cinema->phone)
                        <p class="small mb-2">Điện thoại: {{ $cinema->phone }}</p>
                    @endif
                    <p class="small text-secondary">{{ $cinema->active_screens_count }} phòng chiếu đang hoạt động</p>
                    @if($cinema->description)
                        <p>{{ $cinema->description }}</p>
                    @endif
                    <a class="btn btn-outline-primary btn-sm"
                        href="{{ route('showtimes.index', ['cinema_id' => $cinema->id]) }}">
                        Xem lịch chiếu
                    </a>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="content-panel text-center py-5">
                    <h2 class="h5 fw-bold">Chưa có rạp chiếu</h2>
                    <p class="text-secondary mb-0">Thông tin rạp sẽ được cập nhật sớm.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $cinemas->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
