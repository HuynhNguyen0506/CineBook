@extends('layouts.client')

@section('title', 'Vé điện tử')

@section('content')

<div class="ticket">
    <div class="text-center">
        <div class="display-6">🎟️</div>
        <div class="section-eyebrow">CineBook · Vé điện tử</div>
        <h1 class="h3 fw-bold">Chúc bạn xem phim vui vẻ!</h1>
        <span class="badge text-bg-success">
            {{ $booking->payment_status === 'paid' ? 'ĐÃ THANH TOÁN' : 'CHỜ THANH TOÁN' }}
        </span>
    </div>

    <hr>

    <div class="row g-3 mb-4">
        <div class="col-6">
            <small class="text-secondary">MÃ ĐẶT VÉ</small>
            <div class="h5 fw-bold mt-1">{{ $booking->booking_code }}</div>
        </div>
        <div class="col-6 text-end">
            <small class="text-secondary">TỔNG TIỀN</small>
            <div class="h5 fw-bold text-primary mt-1">{{ number_format($booking->total_amount) }}đ</div>
        </div>
    </div>

    <h2 class="h4 fw-bold">{{ $booking->showtime->movie->title }}</h2>
    <p class="text-secondary mb-2">{{ $booking->showtime->screen->cinema->name }} · {{ $booking->showtime->screen->name }}</p>
    <p class="mb-2"><strong>Thời gian:</strong> {{ $booking->showtime->starts_at->format('d/m/Y · H:i') }}</p>
    <p><strong>Ghế:</strong> {{ $booking->details->pluck('seat_label')->join(', ') }}</p>

    <hr>

    @include('bookings.partials.qr', ['booking' => $booking])

    <button
        class="btn btn-outline-primary w-100 no-print"
        data-print-ticket
        type="button"
    >
        In vé
    </button>
</div>

@endsection