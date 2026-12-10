@extends('layouts.client')

@section('title', 'Chọn ghế - CineBook')

@section('content')
<div class="site-container py-4">
    <a href="{{ route('movies.show', $showtime->movie) }}#showtimes" class="booking-back">
        <span aria-hidden="true">←</span> Quay lại chọn suất chiếu
    </a>

    <div class="section-eyebrow">Bước 2 / 3 · Chọn chỗ ngồi</div>
    <h1 class="h2 fw-bold mb-1">Chọn ghế của bạn</h1>
    <p class="text-secondary">{{ $showtime->movie->title }} · {{ $showtime->screen->cinema->name }} · {{ $showtime->starts_at->format('d/m/Y · H:i') }}</p>

    <form method="POST" action="{{ route('booking.store', $showtime) }}" class="content-panel">
        @csrf
        <div class="screen-label">MÀN HÌNH CHIẾU</div>
        <div class="seat-map">
            @foreach($showtime->screen->seats->groupBy('row_label') as $row => $seats)
                <div class="seat-row">
                    <span class="row-label">{{ $row }}</span>
                    @foreach($seats as $seat)
                        @php($isVip = in_array($row, $vipRows, true))
                        <label class="seat {{ in_array($seat->id, $taken) ? 'taken' : '' }} {{ $isVip ? 'vip' : '' }}">
                            <input
                                type="checkbox"
                                name="seats[]"
                                value="{{ $seat->id }}"
                                data-price="{{ $seatPrices[$seat->id] ?? $showtime->base_price }}"
                                {{ in_array($seat->id, $taken) ? 'disabled' : '' }}
                            >
                            <span>{{ $seat->seat_number }}</span>
                        </label>
                    @endforeach
                </div>
            @endforeach
        </div>
        <div class="seat-legend my-4">
            <span>Ghế thường</span><span class="legend-vip">Ghế VIP</span><span class="legend-taken">Đã đặt</span>
        </div>
        <p id="seat-message" class="alert alert-warning py-2" role="status" hidden></p>
        <div class="seat-summary">
            <div>
                <div class="small text-secondary">Ghế đã chọn</div>
                <strong id="selected-seats" aria-live="polite">Chưa chọn ghế</strong>
                <div class="small text-secondary mt-1">Tối đa 10 ghế mỗi đơn</div>
            </div>
            <div class="d-flex align-items-center justify-content-between gap-3">
                <div><div class="small text-secondary">Tạm tính</div><div id="seat-total" class="seat-summary-total" aria-live="polite">0đ</div></div>
                <button class="btn btn-primary px-4" type="submit">Đặt vé & thanh toán</button>
            </div>
        </div>
    </form>
</div>
@endsection