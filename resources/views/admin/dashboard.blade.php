
@extends('layouts.admin')

@section('title', 'Quản trị CineBook')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Tổng quan quản trị</h1>
        <p class="text-secondary mb-0">Bảng điều khiển CineBook</p>
    </div>

    <a class="btn btn-primary" href="{{ route('admin.movies.index') }}">
        Quản lý phim
    </a>
</div>

{{-- Thống kê tổng quan --}}
<div class="row g-3">

    @foreach([
        'Phim' => $movies,
        'Rạp' => $cinemas,
        'Suất chiếu' => $showtimes,
        'Vé đã thanh toán' => $bookings,
        'Đánh giá chờ duyệt' => $reviews
    ] as $label => $value)

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="text-secondary">{{ $label }}</div>
                <div class="display-6 fw-bold">
                    {{ number_format($value) }}
                </div>
            </div>
        </div>

    @endforeach

    {{-- Doanh thu --}}
    <div class="col-12">
        <div class="stat-card">
            <div class="text-secondary">Tổng doanh thu mô phỏng</div>

            <div class="display-5 fw-bold text-info">
                {{ number_format($revenue) }}đ
            </div>
        </div>
    </div>

</div>

{{-- Các chức năng quản trị --}}
<div class="panel mt-4">

    <h2 class="h5 mb-3">Chức năng quản lý</h2>

    <div class="d-flex flex-wrap gap-2">

        <a class="btn btn-outline-primary"
           href="{{ route('admin.movies.index') }}">
            Quản lý phim
        </a>

        <a class="btn btn-outline-primary"
           href="{{ route('admin.showtimes.index') }}">
            Quản lý suất chiếu
        </a>

        <a class="btn btn-outline-primary"
           href="{{ route('admin.cinemas.index') }}">
            Quản lý rạp
        </a>

        <a class="btn btn-outline-primary"
           href="{{ route('admin.screens.index') }}">
            Quản lý phòng chiếu
        </a>

        <a class="btn btn-outline-primary"
           href="{{ route('admin.seats.index') }}">
            Quản lý ghế
        </a>

        <a class="btn btn-outline-primary"
           href="{{ route('admin.bookings.index') }}">
            Quản lý đặt vé
        </a>

        <a class="btn btn-outline-primary"
           href="{{ route('admin.reviews.index') }}">
            Kiểm duyệt đánh giá
        </a>

    </div>

</div>

@endsection
