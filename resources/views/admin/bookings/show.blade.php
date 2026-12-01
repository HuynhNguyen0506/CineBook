
@extends('layouts.app')

@section('title', 'Chi tiết vé ' . $booking->booking_code)

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

    <div>
        <h1 class="h3 mb-1">Chi tiết đặt vé</h1>

        <p class="text-secondary mb-0">
            Mã vé: {{ $booking->booking_code }}
        </p>
    </div>

    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">
        Quay lại danh sách
    </a>

</div>

<div class="row g-4">

    <div class="col-lg-7">

        <div class="panel h-100">

            <h2 class="h5 mb-3">Thông tin khách hàng</h2>

            <p>
                <strong>Họ tên:</strong>
                {{ $booking->user->name ?? 'Tài khoản đã xóa' }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $booking->user->email ?? '—' }}
            </p>

            <hr>

            <h2 class="h5 mb-3">Thông tin vé</h2>

            <p>
                <strong>Phim:</strong>
                {{ $booking->showtime->movie->title }}
            </p>

            <p>
                <strong>Rạp:</strong>
                {{ $booking->showtime->screen->cinema->name }}
            </p>

            <p>
                <strong>Địa chỉ:</strong>
                {{ $booking->showtime->screen->cinema->address }},
                {{ $booking->showtime->screen->cinema->city }}
            </p>

            <p>
                <strong>Phòng chiếu:</strong>
                {{ $booking->showtime->screen->name }}
            </p>

            <p>
                <strong>Thời gian:</strong>
                {{ $booking->showtime->starts_at->format('d/m/Y H:i') }}
            </p>

            <p>
                <strong>Ghế:</strong>
                {{ $booking->seats->map(fn($seat) => $seat->row_label . $seat->seat_number)->join(', ') }}
            </p>

            <p>
                <strong>Tổng tiền:</strong>
                <span class="fw-bold text-info">
                    {{ number_format($booking->total_amount) }}đ
                </span>
            </p>

            <p>
                <strong>Phương thức:</strong>
                {{ $booking->payment_method ?? 'Chưa thanh toán' }}
            </p>

            <p>
                <strong>Thời điểm thanh toán:</strong>
                {{ $booking->paid_at?->format('d/m/Y H:i') ?? '—' }}
            </p>

            <p class="mb-0">
                <strong>Trạng thái:</strong>

                @if($booking->status === 'paid')
                    <span class="badge text-bg-success">
                        Đã thanh toán
                    </span>
                @elseif($booking->status === 'pending')
                    <span class="badge text-bg-warning">
                        Chờ thanh toán
                    </span>
                @else
                    <span class="badge text-bg-secondary">
                        {{ $booking->status }}
                    </span>
                @endif
            </p>

        </div>

    </div>

    <div class="col-lg-5">

        <div class="panel h-100 text-center">

            <h2 class="h5">Vé điện tử / Mã QR</h2>

            @include('bookings.partials.qr', ['booking' => $booking])

            <div class="small text-secondary">
                Mã QR chỉ dùng để hiển thị thông tin vé,
                không thực hiện check-in.
            </div>

        </div>

    </div>

</div>

@endsection
