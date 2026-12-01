<!doctype html>
<html lang="vi">
<head><meta charset="utf-8"><title>Thanh toán đơn {{ $booking->booking_code }}</title></head>
<body>
<x-alert />
<h2>Thanh toán đơn {{ $booking->booking_code }}</h2>
<p>{{ $info->title }} · {{ $info->cinema }} ({{ $info->screen }}) · {{ $info->start_at->format('d/m/Y H:i') }}</p>

<ul>
    @foreach ($booking->details as $d)
        <li>Ghế {{ $d->seat_label }} ({{ $d->seat_type }}): {{ number_format($d->unit_price, 0, ',', '.') }} đ</li>
    @endforeach
</ul>
<p>Tổng tiền: <b>{{ number_format($booking->total_amount, 0, ',', '.') }} đ</b></p>
<p>Ghế được giữ đến <b>{{ $booking->expires_at->format('H:i') }}</b>. Quá giờ này ghế sẽ được nhả cho người khác.</p>

<p><i>Thanh toán giả lập (dummy): chọn kết quả để thử.</i></p>
<form method="post" action="{{ route('booking.pay', $booking) }}" style="display:inline">
    @csrf
    <button name="result" value="success">Thanh toán thành công</button>
    <button name="result" value="fail">Thanh toán thất bại</button>
</form>
<form method="post" action="{{ route('booking.cancel', $booking) }}" style="display:inline">
    @csrf
    <button>Hủy đơn</button>
</form>
</body>
</html>