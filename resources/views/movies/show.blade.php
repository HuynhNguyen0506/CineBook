@extends('layouts.app') @section('title',$movie->title.' - CineBook') @section('content')<a href="{{ route('movies.index') }}" class="text-decoration-none">← Danh sách phim</a>
<div class="row g-4 mt-1">
    <div class="col-md-4">
        <div class="poster-placeholder poster-large">🎞️</div>
    </div>
    <div class="col-md-8"><span class="badge text-bg-primary">{{ $movie->genre }}</span>
        <h1 class="mt-2">{{ $movie->title }}</h1>
        <p class="text-secondary">{{ $movie->duration }} phút · Khởi chiếu {{ optional($movie->release_date)->format('d/m/Y') }}</p>
        <p>{{ $movie->description }}</p>@if($movie->trailer_url)<a class="btn btn-outline-info" target="_blank" href="{{ $movie->trailer_url }}">Xem trailer</a>@endif<h2 class="h4 mt-4">Suất chiếu sắp tới</h2>@forelse($movie->showtimes as $showtime)<div class="showtime-row">
            <div><strong>{{ $showtime->screen->cinema->name }}</strong>
                <div class="small text-secondary">{{ $showtime->screen->name }} · {{ $showtime->starts_at->format('d/m/Y H:i') }}</div>
            </div><a class="btn btn-primary btn-sm" href="{{ route('booking.seats',$showtime) }}">Chọn ghế · {{ number_format($showtime->base_price) }}đ</a>
        </div>@empty<p class="text-secondary">Chưa có suất chiếu.</p>@endforelse
    </div>
</div>@auth<form method="POST" action="{{ route('reviews.store',$movie) }}" class="panel mt-4">@csrf<h3 class="h5">Đánh giá phim</h3>
    <div class="row g-2">
        <div class="col-md-2"><select class="form-select" name="rating">
                <option value="5">5 sao</option>
                <option value="4">4 sao</option>
                <option value="3">3 sao</option>
                <option value="2">2 sao</option>
                <option value="1">1 sao</option>
            </select></div>
        <div class="col-md-8"><input class="form-control" name="content" placeholder="Nhận xét của bạn"></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Gửi</button></div>
    </div>
</form>@endauth@endsection