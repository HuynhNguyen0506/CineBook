
@if($booking->status === 'paid')

    @php
        $seatNames = $booking->seats
            ->map(fn($seat) => $seat->row_label . $seat->seat_number)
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

        <div id="ticket-qr-{{ $booking->id }}"
             class="ticket-qr mx-auto d-flex justify-content-center">
        </div>

        <div class="fw-bold mt-3">
            Mã vé: {{ $booking->booking_code }}
        </div>

        <div class="small text-secondary mt-2">
            Quét mã QR để xem thông tin vé điện tử.
        </div>

    </div>

    <script>
        (function () {
            const qrElement = document.getElementById(
                'ticket-qr-{{ $booking->id }}'
            );

            const qrContent = @json($qrContent);

            if (!qrElement) return;

            function createQR() {
                if (typeof QRCode === 'undefined') return;

                qrElement.innerHTML = '';

                new QRCode(qrElement, {
                    text: qrContent,
                    width: 190,
                    height: 190,
                    colorDark: '#111827',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.M
                });
            }

            function loadQR(url, fallbackUrl) {
                const script = document.createElement('script');

                script.src = url;

                script.onload = createQR;

                script.onerror = function () {
                    if (fallbackUrl) {
                        loadQR(fallbackUrl, null);
                    } else {
                        qrElement.innerHTML =
                            '<p class="text-warning small">Không tải được thư viện QR. Vui lòng kiểm tra Internet.</p>';
                    }
                };

                document.head.appendChild(script);
            }

            loadQR(
                'https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js'
            );
        })();
    </script>

@else

    <div class="alert alert-warning text-center my-4">
        Mã QR sẽ được tạo sau khi đơn vé thanh toán thành công.
    </div>

@endif
