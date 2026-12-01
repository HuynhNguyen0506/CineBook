<!doctype html>
<html lang="vi">
<head><meta charset="utf-8"><title>Vé điện tử {{ $booking->booking_code }}</title></head>
<body>
<x-alert />
<h2>VÉ ĐIỆN TỬ (E-TICKET)</h2>
<p>Mã đặt vé (Booking ID): <b>{{ $booking->booking_code }}</b></p>
<p>Phim: {{ $info->title }}</p>
<p>Rạp: {{ $info->cinema }} – {{ $info->address }}</p>
<p>Phòng chiếu: {{ $info->screen }}</p>
<p>Suất chiếu: {{ $info->start_at->format('d/m/Y H:i') }}</p>

<table border="1" cellpadding="6">
    <tr><th>Ghế</th><th>Hạng ghế</th><th>Giá</th><th>Mã vé</th></tr>
    @foreach ($booking->details as $d)
        <tr>
            <td>{{ $d->seat_label }}</td>
            <td>{{ $d->seat_type }}</td>
            <td>{{ number_format($d->unit_price, 0, ',', '.') }} đ</td>
            <td>{{ $d->ticket?->ticket_code }}</td>
        </tr>
    @endforeach
</table>
<p>Tổng tiền: <b>{{ number_format($booking->total_amount, 0, ',', '.') }} đ</b></p>
<p><a href="{{ route('tickets.index') }}">Vé của tôi</a></p>
</body>
</html>