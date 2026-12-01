
@if($booking->payment_status === 'paid')
    @php
        $seatNames = $booking->details
            ->pluck('seat_label')
            ->join(', ');

        $qrContent = implode("\n", [
            'CINEBOOK - VE DIEN TU',
            'Ma ve: ' . $booking->booking_code,
            'Khach hang: ' . ($booking->user->name ?? 'Khach hang'),
            'Phim: ' . $booking->showtime->movie->title,
            'Rap: ' . $booking->showtime->screen->cinema->name,
            'Phong: ' . $booking->showtime->screen->name,
            'Ngay gio: ' . $booking->showtime->starts_at->format('d/m/Y H:i'),
            'Ghe: ' . $seatNames,
            'Tong tien: ' . number_format($booking->total_amount) . ' VND',
            'Trang thai: Da thanh toan',
        ]);
    @endphp

    <div class="text-center my-4">
        <div id="ticket-qr-{{ $booking->id }}" class="ticket-qr mx-auto"
             data-qr-content="{{ $qrContent }}"></div>
        <div class="fw-bold mt-3">Mã vé: {{ $booking->booking_code }}</div>
        <div class="small text-secondary mt-2">Quét mã QR để xem thông tin vé điện tử.</div>
    </div>
@else
    <div class="alert alert-warning text-center my-4">
        Mã QR sẽ được tạo sau khi đơn vé thanh toán thành công.
    </div>
@endif
