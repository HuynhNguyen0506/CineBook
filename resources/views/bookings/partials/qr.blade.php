
@if($booking->payment_status === 'paid')
    @php
        $qrContent = \Illuminate\Support\Facades\URL::signedRoute(
            'booking.ticket.scan',
            ['booking' => $booking]
        );
    @endphp

    <div class="text-center my-4">
        <div id="ticket-qr-{{ $booking->id }}" class="ticket-qr mx-auto d-flex justify-content-center"
             data-qr-content="{{ $qrContent }}"></div>
        <div class="fw-bold mt-3">Mã vé: {{ $booking->booking_code }}</div>
        <div class="small text-secondary mt-2">Quét mã QR để mở thông tin vé điện tử.</div>
    </div>
@else
    <div class="alert alert-warning text-center my-4">
        Mã QR sẽ được tạo sau khi đơn vé thanh toán thành công.
    </div>
@endif
