@extends('layouts.app') @section('title','Thanh toán') @section('content')<div class="auth-card">
    <h1 class="h3">Thanh toán đơn vé</h1>
    <p>{{ $booking->showtime->movie->title }} · {{ $booking->showtime->starts_at->format('d/m/Y H:i') }}</p>
    <p>Ghế: {{ $booking->seats->map(fn($s)=>$s->row_label.$s->seat_number)->join(', ') }}</p>
    <h2 class="h4 text-info">{{ number_format($booking->total_amount) }}đ</h2>
    <div class="alert alert-warning small">Đây là thanh toán mô phỏng, không phát sinh giao dịch hoặc trừ tiền thật.</div>
    <form method="POST" action="{{ route('booking.pay',$booking) }}">@csrf<input type="hidden" name="method" value="demo"><button class="btn btn-primary w-100" {{ $booking->status==='paid'?'disabled':'' }}>Xác nhận thanh toán giả lập</button></form>
</div>@endsection