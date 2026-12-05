@extends('layouts.client')

@section('title', 'Thanh toán - CineBook')

@section('content')
<div class="site-container">
    <section class="payment-card content-panel">
        <div class="text-center mb-4">
            <div class="section-eyebrow">Bước 3 / 3 · Hoàn tất đặt vé</div>
            <h1 class="h2 fw-bold">Xác nhận đơn vé</h1>
            <p class="text-secondary mb-0">Kiểm tra thông tin trước khi hoàn tất.</p>
        </div>
        <div class="border rounded-4 p-3 p-md-4 mb-3">
            <div class="d-flex justify-content-between gap-3">
                <span class="text-secondary">Phim</span>
                <strong class="text-end">{{ $booking->showtime->movie->title }}</strong>
            </div>
            <hr>
            <div class="d-flex justify-content-between gap-3 mb-2">
                <span class="text-secondary">Rạp & phòng</span>
                <strong class="text-end">
                    {{ $booking->showtime->screen->cinema->name }} · {{ $booking->showtime->screen->name }}
                </strong>
            </div>
            <div class="d-flex justify-content-between gap-3 mb-2">
                <span class="text-secondary">Suất chiếu</span>
                <strong>{{ $booking->showtime->starts_at->format('d/m/Y · H:i') }}</strong>
            </div>
            <div class="d-flex justify-content-between gap-3">
                <span class="text-secondary">Ghế</span>
                <strong class="text-end">{{ $booking->details->pluck('seat_label')->join(', ') }}</strong>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center py-2 mb-2">
            <span class="text-secondary">Tổng thanh toán</span>
            <strong class="fs-4 text-primary">{{ number_format($booking->total_amount) }}đ</strong>
        </div>
        <p class="small text-secondary">Vé được giữ đến {{ $booking->expires_at?->format('d/m/Y H:i') }}.</p>
        <form method="POST" action="{{ route('booking.pay', $booking) }}">
            @csrf
                        @if(config('services.vnpay.tmn_code'))
                <button name="method" value="vnpay" class="btn btn-primary btn-lg w-100">Thanh toán qua VNPAY</button>
            @endif
            <button name="method" value="demo" class="btn btn-outline-primary w-100 mt-2">Thanh toán mô phỏng (thành công)</button>
            <button name="method" value="demo_fail" class="btn btn-outline-danger w-100 mt-2">Thanh toán mô phỏng (thất bại)</button>
        </form>
        <form method="POST" action="{{ route('booking.cancel', $booking) }}" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-link text-secondary w-100">Hủy đơn và giải phóng ghế</button>
        </form>
    </section>
</div>
@endsection
