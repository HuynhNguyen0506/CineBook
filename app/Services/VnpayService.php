<?php

namespace App\Services;

use App\Models\Booking;

// Cổng VNPAY sandbox, API 2.1.0 (huong-dan/02, mục 4.4–4.6)
class VnpayService
{
    public function paymentUrl(Booking $booking, string $ip): string
    {
        $params = [
            'vnp_Version' => '2.1.0',
            'vnp_Command' => 'pay',
            'vnp_BankCode' => 'VNBANK', // thẻ ATM / tài khoản nội địa; bỏ dòng này thì VNPAY mặc định mở trang QR
            'vnp_TmnCode' => config('services.vnpay.tmn_code'),
            'vnp_Amount' => (int) round($booking->total_amount * 100),
            'vnp_CreateDate' => now()->format('YmdHis'),
            'vnp_CurrCode' => 'VND',
            'vnp_IpAddr' => $ip,
            'vnp_Locale' => 'vn',
            'vnp_OrderInfo' => 'Thanh toan don ve ' . $booking->booking_code,
            'vnp_OrderType' => 'other',
            'vnp_ReturnUrl' => route('vnpay.return'),
            'vnp_ExpireDate' => $booking->expires_at->format('YmdHis'),
            // TxnRef không được trùng trong ngày: thêm giờ phút giây để thử lại được
            'vnp_TxnRef' => $booking->booking_code . '-' . now()->format('His'),
        ];

        return config('services.vnpay.url') . '?' . $this->query($params) . '&vnp_SecureHash=' . $this->hash($params);
    }

    public function verify(array $params): bool
    {
        $received = strtolower((string) ($params['vnp_SecureHash'] ?? ''));
        unset($params['vnp_SecureHash'], $params['vnp_SecureHashType']);
        $params = array_filter($params, fn ($key) => str_starts_with($key, 'vnp_'), ARRAY_FILTER_USE_KEY);

        return $received !== '' && hash_equals($this->hash($params), $received);
    }

    private function hash(array $params): string
    {
        return hash_hmac('sha512', $this->query($params), (string) config('services.vnpay.hash_secret'));
    }

    private function query(array $params): string
    {
        ksort($params);

        return http_build_query($params); // urlencode giống code mẫu PHP của VNPAY
    }
}