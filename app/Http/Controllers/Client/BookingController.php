<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Notification;
use App\Models\Pricing;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\ShowtimeSeat;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function seats(Showtime $showtime)
    {
        abort_unless(in_array($showtime->status, ['scheduled', 'active'], true), 404);
        abort_if($showtime->start_at->isPast(), 404);

        $showtime->load('movie', 'screen.cinema', 'screen.seats');
        $this->ensureSeatMap($showtime);
        $this->releaseExpiredHolds($showtime->id);

        $taken = ShowtimeSeat::where('showtime_id', $showtime->id)
            ->whereIn('status', ['held', 'booked'])
            ->pluck('seat_id')
            ->all();
        $seatPrices = $showtime->screen->seats
            ->mapWithKeys(fn (Seat $seat) => [$seat->id => $this->ticketPrice($showtime, $seat->seat_type)]);

        return view('bookings.seats', compact('showtime', 'taken', 'seatPrices'));
    }

    public function store(Request $request, Showtime $showtime)
    {
        $data = $request->validate([
            'seats' => 'required|array|min:1|max:10',
            'seats.*' => 'required|integer|distinct|exists:seats,id',
        ]);

        $booking = DB::transaction(function () use ($data, $showtime) {
            $lockedShowtime = Showtime::with('movie')->lockForUpdate()->findOrFail($showtime->id);
            abort_unless(in_array($lockedShowtime->status, ['scheduled', 'active'], true), 422, 'Suất chiếu không còn mở đặt vé.');
            abort_if($lockedShowtime->start_at->isPast(), 422, 'Suất chiếu đã bắt đầu.');

            $seatIds = array_map('intval', $data['seats']);
            $this->ensureSeatMap($lockedShowtime);
            $this->releaseExpiredHolds($lockedShowtime->id);

            $showtimeSeats = ShowtimeSeat::with('seat')
                ->where('showtime_id', $lockedShowtime->id)
                ->whereIn('seat_id', $seatIds)
                ->lockForUpdate()
                ->get();

            if ($showtimeSeats->count() !== count($seatIds)) {
                abort(422, 'Một hoặc nhiều ghế không thuộc phòng chiếu này.');
            }

            if ($showtimeSeats->contains(fn (ShowtimeSeat $seat) => $seat->status !== 'available')) {
                abort(409, 'Một hoặc nhiều ghế vừa được người khác giữ hoặc đặt.');
            }

            $user = auth()->user();
            $holdUntil = now()->addMinutes(10);
            $prices = [];
            $total = 0;

            foreach ($showtimeSeats as $showtimeSeat) {
                $price = $this->ticketPrice($lockedShowtime, $showtimeSeat->seat->seat_type);
                $prices[$showtimeSeat->id] = $price;
                $total += $price;
            }

            $booking = Booking::create([
                'booking_code' => 'CB' . strtoupper(Str::random(10)),
                'user_id' => $user->id,
                'showtime_id' => $lockedShowtime->id,
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $user->phone,
                'subtotal' => $total,
                'discount_amount' => 0,
                'total_amount' => $total,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'expires_at' => $holdUntil,
            ]);

            foreach ($showtimeSeats as $showtimeSeat) {
                $showtimeSeat->update([
                    'status' => 'held',
                    'held_by_user_id' => $user->id,
                    'hold_token' => (string) Str::uuid(),
                    'held_until' => $holdUntil,
                ]);

                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'showtime_seat_id' => $showtimeSeat->id,
                    'seat_label' => $showtimeSeat->seat->row_label . $showtimeSeat->seat->seat_number,
                    'seat_type' => $showtimeSeat->seat->seat_type,
                    'unit_price' => $prices[$showtimeSeat->id],
                ]);
            }

            return $booking;
        });

        return redirect()->route('booking.payment', $booking);
    }

    public function payment(Booking $booking)
    {
        $this->authorizeBooking($booking);

        if ($booking->payment_status === 'paid') {
            return redirect()->route('booking.ticket', $booking);
        }

        if ($booking->status !== 'pending') {
            return redirect()->route('booking.history')
                ->with('error', 'Đơn đặt vé đã hết hạn hoặc không còn hiệu lực.');
        }

        if (!$booking->expires_at || $booking->expires_at->isPast()) {
            DB::transaction(fn () => $this->releaseBookingSeats($booking, 'expired'));

            return redirect()->route('booking.history')
                ->with('error', 'Đơn đặt vé đã hết hạn hoặc không còn hiệu lực.');
        }

        $booking->load('showtime.movie', 'showtime.screen.cinema', 'details.showtimeSeat.seat');

        return view('bookings.payment', compact('booking'));
    }

    public function pay(Request $request, Booking $booking)
    {
        $this->authorizeBooking($booking);
        $request->validate(['method' => 'required|in:demo']);

        $paymentResult = DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($lockedBooking->payment_status === 'paid') {
                return 'paid';
            }

            if ($lockedBooking->status !== 'pending') {
                return 'unavailable';
            }

            if (!$lockedBooking->expires_at || $lockedBooking->expires_at->isPast()) {
                $this->releaseBookingSeats($lockedBooking, 'expired');
                return 'expired';
            }

            $details = $lockedBooking->details()->with('showtimeSeat')->get();
            if ($details->isEmpty()) {
                return 'unavailable';
            }

            $seatIds = $details->pluck('showtime_seat_id');
            $heldSeats = ShowtimeSeat::whereIn('id', $seatIds)
                ->where('status', 'held')
                ->where('held_by_user_id', $lockedBooking->user_id)
                ->lockForUpdate()
                ->get(['id']);

            if ($heldSeats->count() !== $details->count()) {
                $this->releaseBookingSeats($lockedBooking, 'expired');
                return 'unavailable';
            }

            ShowtimeSeat::whereIn('id', $seatIds)->update([
                'status' => 'booked',
                'held_by_user_id' => null,
                'hold_token' => null,
                'held_until' => null,
            ]);

            $lockedBooking->update([
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'payment_method' => 'mock',
                'transaction_code' => 'DEMO-' . strtoupper(Str::random(10)),
                'paid_at' => now(),
                'confirmed_at' => now(),
                'expires_at' => null,
            ]);

            foreach ($details as $detail) {
                Ticket::firstOrCreate(
                    ['booking_detail_id' => $detail->id],
                    [
                        'ticket_code' => 'TKT-' . strtoupper(Str::random(12)),
                        'status' => 'valid',
                        'issued_at' => now(),
                    ]
                );
            }

            Notification::create([
                'user_id' => $lockedBooking->user_id,
                'title' => 'Đặt vé thành công',
                'message' => 'Đơn ' . $lockedBooking->booking_code . ' đã được xác nhận.',
                'type' => 'booking',
                'data' => ['booking_id' => $lockedBooking->id],
            ]);

            return 'paid';
        });

        if ($paymentResult === 'expired') {
            return redirect()->route('booking.history')
                ->with('error', 'Thời gian giữ ghế đã hết. Vui lòng chọn ghế lại.');
        }

        if ($paymentResult === 'unavailable') {
            return redirect()->route('booking.history')
                ->with('error', 'Ghế không còn được giữ cho đơn này. Vui lòng đặt lại.');
        }

        return redirect()->route('booking.ticket', $booking)
            ->with('success', 'Thanh toán mô phỏng thành công!');
    }

    public function cancel(Booking $booking)
    {
        $this->authorizeBooking($booking);

        DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::lockForUpdate()->findOrFail($booking->id);
            abort_if($lockedBooking->payment_status === 'paid', 409, 'Vé đã thanh toán nên không thể hủy tại đây.');
            $this->releaseBookingSeats($lockedBooking, 'cancelled');
        });

        return redirect()->route('booking.history')->with('success', 'Đã hủy đơn và giải phóng ghế.');
    }

    public function ticket(Booking $booking)
    {
        $this->authorizeBooking($booking);
        abort_unless($booking->payment_status === 'paid', 404);
        $booking->load(
            'user',
            'showtime.movie',
            'showtime.screen.cinema',
            'details.showtimeSeat.seat',
            'details.ticket'
        );

        return view('bookings.ticket', compact('booking'));
    }

    public function history()
    {
        $bookings = Booking::with('showtime.movie', 'showtime.screen.cinema', 'details.showtimeSeat.seat')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('bookings.history', compact('bookings'));
    }

    private function ensureSeatMap(Showtime $showtime): void
    {
        $seatIds = Seat::where('screen_id', $showtime->screen_id)->pluck('id');

        foreach ($seatIds as $seatId) {
            ShowtimeSeat::firstOrCreate(
                ['showtime_id' => $showtime->id, 'seat_id' => $seatId],
                ['status' => 'available']
            );
        }
    }

    private function releaseExpiredHolds(int $showtimeId): void
    {
        DB::transaction(function () use ($showtimeId) {
            $expiredBookingIds = BookingDetail::whereHas('showtimeSeat', function ($query) use ($showtimeId) {
                $query->where('showtime_id', $showtimeId)
                    ->where('status', 'held')
                    ->where('held_until', '<=', now());
            })->pluck('booking_id')->unique();

            Booking::whereIn('id', $expiredBookingIds)
                ->where('status', 'pending')
                ->update(['status' => 'expired']);

            ShowtimeSeat::where('showtime_id', $showtimeId)
                ->where('status', 'held')
                ->where('held_until', '<=', now())
                ->update([
                    'status' => 'available',
                    'held_by_user_id' => null,
                    'hold_token' => null,
                    'held_until' => null,
                ]);
        });
    }

    private function releaseBookingSeats(Booking $booking, string $status): void
    {
        $showtimeSeatIds = $booking->details()->pluck('showtime_seat_id');

        ShowtimeSeat::whereIn('id', $showtimeSeatIds)
            ->where('status', 'held')
            ->where('held_by_user_id', $booking->user_id)
            ->update([
                'status' => 'available',
                'held_by_user_id' => null,
                'hold_token' => null,
                'held_until' => null,
            ]);

        $booking->update([
            'status' => $status,
            'payment_status' => 'unpaid',
            'cancelled_at' => $status === 'cancelled' ? now() : null,
            'expires_at' => null,
        ]);
    }

    private function authorizeBooking(Booking $booking): void
    {
        abort_unless($booking->user_id === auth()->id(), 403);
    }

    private function ticketPrice(Showtime $showtime, string $seatType): float
    {
        $price = (float) $showtime->base_price;
        $date = $showtime->start_at;
        $dayType = $date->isWeekend() ? 'weekend' : 'weekday';
        $time = $date->format('H:i:s');

        $rules = Pricing::where('is_active', true)
            ->where(function ($query) use ($seatType) {
                $query->whereNull('seat_type')->orWhere('seat_type', $seatType);
            })
            ->where(function ($query) use ($dayType) {
                $query->where('day_type', 'all')->orWhere('day_type', $dayType);
            })
            ->where(function ($query) use ($date) {
                $query->whereNull('valid_from')->orWhereDate('valid_from', '<=', $date->toDateString());
            })
            ->where(function ($query) use ($date) {
                $query->whereNull('valid_until')->orWhereDate('valid_until', '>=', $date->toDateString());
            })
            ->orderByDesc('priority')
            ->orderBy('id')
            ->get();

        foreach ($rules as $rule) {
            if ($rule->start_time && $rule->end_time) {
                $inRange = $rule->start_time <= $rule->end_time
                    ? $time >= $rule->start_time && $time <= $rule->end_time
                    : $time >= $rule->start_time || $time <= $rule->end_time;

                if (!$inRange) {
                    continue;
                }
            }

            $value = (float) $rule->adjustment_value;
            $price = $rule->adjustment_type === 'percentage'
                ? $price * (1 + ($value / 100))
                : $price + $value;
        }

        return round($price, 2);
    }
}
