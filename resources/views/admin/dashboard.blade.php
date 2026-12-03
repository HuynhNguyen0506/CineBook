
@extends('layouts.admin')

@section('title', 'Tổng quan quản trị')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Tổng quan quản trị</h1>
        <p class="text-secondary mb-0">Theo dõi nhanh hoạt động và tình hình vận hành CineBook.</p>
    </div>

    <a class="btn btn-primary" href="{{ route('admin.movies.create') }}">
        + Thêm phim
    </a>
</div>

<div class="row g-3">
    @foreach([
        ['label' => 'Phim', 'value' => $movies, 'route' => 'admin.movies.index', 'hint' => 'Danh mục phim'],
        ['label' => 'Rạp chiếu', 'value' => $cinemas, 'route' => 'admin.cinemas.index', 'hint' => 'Hệ thống rạp'],
        ['label' => 'Suất chiếu', 'value' => $showtimes, 'route' => 'admin.showtimes.index', 'hint' => 'Lịch chiếu'],
        ['label' => 'Vé đã thanh toán', 'value' => $bookings, 'route' => 'admin.bookings.index', 'hint' => 'Đơn đặt vé'],
        ['label' => 'Đánh giá chờ duyệt', 'value' => $reviews, 'route' => 'admin.reviews.index', 'hint' => 'Kiểm duyệt nội dung'],
    ] as $stat)
        <div class="col-6 col-md-4 col-xl">
            <a class="stat-card admin-stat-card" href="{{ route($stat['route']) }}">
                <span class="admin-stat-label">{{ $stat['label'] }}</span>
                <strong class="admin-stat-value">{{ number_format($stat['value']) }}</strong>
                <span class="admin-stat-hint">{{ $stat['hint'] }} <span aria-hidden="true">→</span></span>
            </a>
        </div>
    @endforeach

    <div class="col-12">
        <section class="admin-revenue-card">
            <div>
                <span class="admin-revenue-label">Tổng doanh thu</span>
                <strong>{{ number_format($revenue) }}đ</strong>
            </div>
            <span class="admin-revenue-note">Tổng hợp từ các đơn đã thanh toán</span>
        </section>
    </div>
</div>

<section class="panel admin-quick-panel mt-4">
    <div class="admin-section-heading">
        <div>
            <h2 class="h5 mb-1">Truy cập nhanh</h2>
            <p class="text-secondary mb-0">Mở trực tiếp khu vực cần quản lý.</p>
        </div>
    </div>
    <div class="admin-quick-links">
        @foreach([
            ['title' => 'Phim', 'description' => 'Thêm và cập nhật phim', 'route' => 'admin.movies.index'],
            ['title' => 'Suất chiếu', 'description' => 'Sắp xếp lịch chiếu', 'route' => 'admin.showtimes.index'],
            ['title' => 'Rạp & phòng', 'description' => 'Quản lý địa điểm và phòng', 'route' => 'admin.cinemas.index'],
            ['title' => 'Ghế', 'description' => 'Sơ đồ ghế theo phòng', 'route' => 'admin.seats.index'],
            ['title' => 'Đặt vé', 'description' => 'Tra cứu đơn của khách', 'route' => 'admin.bookings.index'],
            ['title' => 'Đánh giá', 'description' => 'Kiểm duyệt đánh giá', 'route' => 'admin.reviews.index'],
            ['title' => 'Báo cáo', 'description' => 'Xem doanh thu', 'route' => 'admin.reports.index'],
        ] as $link)
            <a class="admin-quick-link" href="{{ route($link['route']) }}">
                <span>
                    <strong>{{ $link['title'] }}</strong>
                    <small>{{ $link['description'] }}</small>
                </span>
                <span class="admin-quick-arrow" aria-hidden="true">→</span>
            </a>
        @endforeach
    </div>
</section>

@endsection
