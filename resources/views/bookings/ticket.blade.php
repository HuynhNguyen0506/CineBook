@extends('layouts.app')

@section('title', 'Vé điện tử')

@section('content')

<div class="ticket">

    <div class="text-center">
        <div class="display-6">🎟️</div>

        <h1 class="h3">VÉ ĐIỆN TỬ CINEBOOK</h1>

        <span class="badge text-bg-success">
            {{ $booking->status === 'paid' ? 'ĐÃ THANH TOÁN' : 'CHỜ THANH TOÁN' }}
        </span>
    </div>

    <hr>

    <div class="row">
        <div class="col-6">
            <small>MÃ ĐẶT VÉ</small>
            <h4>{{ $booking->booking_code }}</h4>
        </div>

        <div class="col-6 text-end">
            <small>TỔNG TIỀN</small>
            <h4>{{ number_format($booking->total_amount) }}đ</h4>
        </div>
    </div>

    <h2 class="h4">
        {{ $booking->showtime->movie->title }}
    </h2>

    <p>
        {{ $booking->showtime->screen->cinema->name }}
        ·
        {{ $booking->showtime->screen->name }}
    </p>

    <p>
        Thời gian:
        {{ $booking->showtime->starts_at->format('d/m/Y H:i') }}
    </p>

    <p>
        Ghế:
        <strong>
            {{ $booking->seats->map(fn($s) => $s->row_label . $s->seat_number)->join(', ') }}
        </strong>
    </p>

    <hr>

    @include('bookings.partials.qr', ['booking' => $booking])

    <button class="btn btn-outline-primary w-100" onclick="window.print()">
        In vé
    </button>

</div>

@endsection