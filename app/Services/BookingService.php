<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Showtime;
use App\Models\ShowtimeSeat;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public const HOLD_MINUTES = 10;

    public function __construct(
        private PricingService $pricing,
        private NotificationService $notifier,
    ) {}

    // Tạo các dòng showtime_seats cho suất chiếu nếu chưa có (một dòng cho mỗi ghế đang hoạt động của phòng chiếu)
    public function ensureSeats(Showtime $showtime): void
    {
        $now = now();
        $rows = DB::table('seats')
            ->where('screen_id', $showtime->screen_id)
            ->where('status', 'active')
            ->pluck('id')
            ->map(fn ($seatId) => [
                'showtime_id' => $showtime->id,
                'seat_id' => $seatId,
                'status' => 'available',
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();

        DB::table('showtime_seats')->insertOrIgnore($rows);
    }

    // Giữ ghế trong HOLD_MINUTES phút và tạo đơn pending
    public function hold(User $user, Showtime $showtime, array $seatIds): Booking
    {
        $this->ensureSeats($showtime);
        $token = (string) Str::uuid();
        $now = now();

        return DB::transaction(function () use ($user, $showtime, $seatIds, $token, $now) {
            // Một câu UPDATE có điều kiện: chỉ lấy ghế còn trống hoặc đang giữ nhưng đã hết hạn,
            // nên hai người bấm cùng lúc thì chỉ một người lấy được ghế.
            $held = ShowtimeSeat::where('showtime_id', $showtime->id)
                ->whereIn('seat_id', $seatIds)
                ->where(fn ($q) => $q->where('status', 'available')
                    ->orWhere(fn ($q) => $q->where('status', 'held')->where('held_until', '<', $now)))
                ->update([
                    'status' => 'held',
                    'held_by_user_id' => $user->id,
                    'hold_token' => $token,
                    'held_until' => $now->copy()->addMinutes(self::HOLD_MINUTES),
                ]);

            if ($held !== count($seatIds)) {
                // ném lỗi trong transaction để hủy luôn những ghế vừa giữ được
                throw ValidationException::withMessages([
                    'seats' => 'Có ghế vừa được người khác đặt hoặc không hợp lệ, vui lòng chọn lại.',
                ]);
            }

            $booking = Booking::create([
                'booking_code' => strtoupper(Str::random(8)),
                'user_id' => $user->id,
                'showtime_id' => $showtime->id,
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $user->phone,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'expires_at' => $now->copy()->addMinutes(self::HOLD_MINUTES),
            ]);

            $total = 0;
            foreach (ShowtimeSeat::with('seat')->where('hold_token', $token)->get() as $ss) {
                $price = $this->pricing->price($showtime, $ss->seat->seat_type);
                $booking->details()->create([
                    'showtime_seat_id' => $ss->id,
                    'seat_label' => $ss->seat->row_label.$ss->seat->seat_number,
                    'seat_type' => $ss->seat->seat_type,
                    'unit_price' => $price,
                ]);
                $total += $price;
            }
            $booking->update(['subtotal' => $total, 'total_amount' => $total]);

            return $booking;
        });
    }

    // Thanh toán thành công: ghế chuyển sang booked, đơn confirmed, sinh vé. Trả về false nếu đã hết hạn giữ ghế.
    public function confirm(Booking $booking): bool
    {
        DB::beginTransaction();
        try {
            $ids = $booking->details()->pluck('showtime_seat_id');
            $booked = ShowtimeSeat::whereIn('id', $ids)
                ->where('status', 'held')
                ->where('held_by_user_id', $booking->user_id)
                ->where('held_until', '>', now())
                ->update(['status' => 'booked', 'hold_token' => null, 'held_until' => null]);

            if ($booked !== $ids->count()) {
                DB::rollBack();
                $this->release($booking, 'expired');

                return false;
            }

            $booking->update([
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'payment_method' => 'mock',
                'transaction_code' => 'MOCK-'.strtoupper(Str::random(10)),
                'paid_at' => now(),
                'confirmed_at' => now(),
            ]);

            foreach ($booking->details()->get() as $i => $detail) {
                Ticket::create([
                    'booking_detail_id' => $detail->id,
                    'ticket_code' => $booking->booking_code.'-'.($i + 1),
                    'status' => 'valid',
                    'issued_at' => now(),
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $this->notify($booking->user_id, 'Đặt vé thành công', "Đơn {$booking->booking_code} đã được xác nhận. Xem vé trong mục Vé của tôi.");

        return true;
    }

    // Thanh toán thất bại: đơn vẫn pending để người dùng thử lại trong thời gian giữ ghế
    public function fail(Booking $booking): void
    {
        $booking->update(['payment_status' => 'failed']);
        $this->notify($booking->user_id, 'Thanh toán thất bại', "Đơn {$booking->booking_code} thanh toán chưa thành công. Bạn có thể thử lại hoặc hủy đơn.");
    }

    // Hủy hoặc hết hạn: nhả ghế, đổi trạng thái đơn
    public function release(Booking $booking, string $status = 'cancelled'): void
    {
        DB::transaction(function () use ($booking, $status) {
            ShowtimeSeat::whereIn('id', $booking->details()->pluck('showtime_seat_id'))
                ->where('status', 'held')
                ->where('held_by_user_id', $booking->user_id)
                ->update(['status' => 'available', 'held_by_user_id' => null, 'hold_token' => null, 'held_until' => null]);

            $booking->update(['status' => $status, 'cancelled_at' => now()]);
        });
    }

    // Thông tin hiển thị của một suất chiếu: phim, rạp, phòng, giờ
    public function showtimeInfo(int $showtimeId): object
    {
        $info = DB::table('showtimes')
            ->join('movies', 'movies.id', '=', 'showtimes.movie_id')
            ->join('screens', 'screens.id', '=', 'showtimes.screen_id')
            ->join('cinemas', 'cinemas.id', '=', 'screens.cinema_id')
            ->where('showtimes.id', $showtimeId)
            ->first(['movies.title', 'cinemas.name as cinema', 'cinemas.address', 'screens.name as screen', 'showtimes.start_at']);

        abort_unless($info, 404);
        $info->start_at = Carbon::parse($info->start_at);

        return $info;
    }

    private function notify(int $userId, string $title, string $message): void
    {
        try {
            $this->notifier->send($userId, $title, $message);
        } catch (\Throwable $e) {
            report($e); // lỗi gửi thông báo không được làm hỏng việc đặt vé
        }
    }
}