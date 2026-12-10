@extends('layouts.client')

@section('title', 'Vé của tôi - CineBook')

@section('content')
<div class="site-container py-4">
    <div class="section-eyebrow">Tài khoản CineBook</div>
    <h1 class="h2 fw-bold mb-4">Vé của tôi</h1>
    <ul class="nav nav-pills booking-history-tabs mb-4" aria-label="Bộ lọc vé">
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'upcoming' ? 'active' : '' }}" href="{{ route('booking.history') }}" @if($tab === 'upcoming') aria-current="page" @endif>Vé sắp chiếu</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'past' ? 'active' : '' }}" href="{{ route('booking.history', ['tab' => 'past']) }}" @if($tab === 'past') aria-current="page" @endif>Vé đã xem</a>
        </li>
    </ul>
    <div class="content-panel">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Mã vé</th>
                        <th>Phim</th>
                        <th>Suất chiếu</th>
                        <th>Ghế</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                        <tr>
                            <td class="fw-semibold">{{ $b->booking_code }}</td>
                            <td>{{ $b->showtime->movie->title }}</td>
                            <td class="text-nowrap">{{ $b->showtime->starts_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $b->details->pluck('seat_label')->join(', ') }}</td>
                            <td class="text-nowrap">{{ number_format($b->total_amount) }}đ</td>
                            <td>
                                @if($b->payment_status === 'paid')
                                    <span class="badge text-bg-success">Đã thanh toán</span>
                                @elseif($b->status === 'pending')
                                    <span class="badge text-bg-warning">Chờ thanh toán</span>
                                @else
                                    <span class="badge text-bg-secondary">{{ $b->status }}</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if($b->payment_status === 'paid')
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('booking.ticket', $b) }}">Xem vé</a>
                                @elseif($b->status === 'pending')
                                    <a class="btn btn-sm btn-primary" href="{{ route('booking.payment', $b) }}">Thanh toán</a>
                                @else
                                    <span class="text-secondary small">Không còn hiệu lực</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="fs-1 mb-2">🎟️</div>
                                <strong>Bạn chưa có đơn đặt vé</strong>
                                <div class="mt-2">
                                    <a href="{{ route('movies.index') }}">Khám phá phim</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bookings->hasPages())
            <div class="bookings-pagination mt-4">
                {{ $bookings->appends(['tab' => $tab])->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection