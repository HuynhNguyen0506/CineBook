<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Notification;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\ShowtimeSeat;
use App\Models\Ticket;
use App\Services\PricingService;
use App\Services\VnpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function __construct(private PricingService $pricing) {}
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
            ->mapWithKeys(function (Seat $seat) use ($showtime) {
                return [$seat->id => $this->ticketPrice($showtime, $seat)];
            });
        $vipRows = $this->vipRows($showtime);

        return view('bookings.seats', compact('showtime', 'taken', 'seatPrices', 'vipRows'));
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

            $vipRows = $this->vipRows($lockedShowtime);
            $seatTypes = $showtimeSeats
                ->map(fn (ShowtimeSeat $showtimeSeat) => in_array(
                    $showtimeSeat->seat->row_label,
                    $vipRows,
                    true
                ) ? 'vip' : 'regular')
                ->unique();

            if ($seatTypes->count() > 1) {
                abort(422, 'Một đơn chỉ được chọn một loại ghế: ghế thường hoặc ghế VIP.');
            }

            if ($showtimeSeats->contains(fn (ShowtimeSeat $seat) => $seat->status !== 'available')) {
                return null; // ghế vừa bị người khác giữ: chưa ghi đơn nào, báo lỗi ở ngoài transaction
            }

            $user = auth()->user();
            $holdUntil = now()->addMinutes(10);
            $prices = [];
            $total = 0;

            foreach ($showtimeSeats as $showtimeSeat) {
                $price = $this->ticketPrice($lockedShowtime, $showtimeSeat->seat);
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

            if (! $booking) {
                return back()->with('error', 'Ghế bạn chọn vừa được người khác giữ hoặc đặt. Vui lòng chọn ghế khác.');
                }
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

        public function pay(Request $request, Booking $booking, VnpayService $vnpay)
    {
        $this->authorizeBooking($booking);
        $method = $request->validate(['method' => 'required|in:demo,demo_fail,vnpay'])['method'];

        if ($booking->payment_status === 'paid') {
            return redirect()->route('booking.ticket', $booking);
        }

        if ($booking->status !== 'pending' || !$booking->expires_at || $booking->expires_at->isPast()) {
            return redirect()->route('booking.payment', $booking);
        }

        if ($method === 'vnpay') {
            return redirect()->away($vnpay->paymentUrl($booking, $request->ip()));
        }

        if ($method === 'demo_fail') {
            $this->markFailed($booking);

            return redirect()->route('booking.payment', $booking)
                ->with('error', 'Thanh toán thất bại. Bạn có thể thử lại hoặc hủy đơn.');
        }

        $paymentResult = DB::transaction(fn () => $this->settle(
            Booking::lockForUpdate()->findOrFail($booking->id),
            'mock',
            'DEMO-' . strtoupper(Str::random(10))
        ));

        return $this->afterSettle($paymentResult, $booking);
    }

    // ReturnUrl: chỉ kiểm chữ ký và báo kết quả cho khách, KHÔNG cập nhật đơn (IPN mới cập nhật)
    public function vnpayReturn(Request $request, VnpayService $vnpay)
    {
        $data = $request->query();
        if (!$vnpay->verify($data)) {
            return redirect()->route('booking.history')->with('error', 'Dữ liệu thanh toán không hợp lệ.');
        }

        $booking = Booking::where('booking_code', Str::before($data['vnp_TxnRef'] ?? '', '-'))->firstOrFail();
        $this->authorizeBooking($booking);

        if ($booking->payment_status === 'paid') {
            return redirect()->route('booking.ticket', $booking)->with('success', 'Thanh toán VNPAY thành công!');
        }

        if (($data['vnp_ResponseCode'] ?? '') === '00') {
            return redirect()->route('booking.history')
                ->with('success', 'VNPAY đã nhận thanh toán, hệ thống đang xác nhận đơn. Vui lòng tải lại sau ít phút.');
        }

        return redirect()->route('booking.payment', $booking)
            ->with('error', 'Thanh toán VNPAY không thành công. Bạn có thể thử lại hoặc hủy đơn.');
    }

    // IPN: VNPAY gọi server-to-server; đây là nơi duy nhất VNPAY cập nhật đơn (huong-dan/02, mục 4.6)
    public function vnpayIpn(Request $request, VnpayService $vnpay)
    {
        $data = $request->query();
        if (!$vnpay->verify($data)) {
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid signature']);
        }

        return DB::transaction(function () use ($data) {
            $booking = Booking::where('booking_code', Str::before($data['vnp_TxnRef'] ?? '', '-'))
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return response()->json(['RspCode' => '01', 'Message' => 'Order not found']);
            }

            if ((int) ($data['vnp_Amount'] ?? 0) !== (int) round($booking->total_amount * 100)) {
                return response()->json(['RspCode' => '04', 'Message' => 'Invalid amount']);
            }

            if ($booking->status !== 'pending' || $booking->payment_status === 'paid') {
                return response()->json(['RspCode' => '02', 'Message' => 'Order already confirmed']);
            }

            if (($data['vnp_ResponseCode'] ?? '') === '00' && ($data['vnp_TransactionStatus'] ?? '') === '00') {
                $result = $this->settle($booking, 'vnpay', $data['vnp_TransactionNo'] ?? $data['vnp_TxnRef']);
                if ($result !== 'paid') {
                    // khách đã trả tiền nhưng ghế không còn giữ: cần hoàn tiền thủ công
                    Log::warning('VNPAY paid but seats unavailable', ['booking' => $booking->booking_code, 'txn' => $data['vnp_TransactionNo'] ?? null]);
                }
            } else {
                $this->markFailed($booking);
            }

            return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success']);
        });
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

    public function scan(Booking $booking)
    {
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

        public function history(Request $request)
    {
        // FR-05: tách Vé sắp chiếu / Vé đã xem theo giờ chiếu
        $tab = $request->query('tab') === 'past' ? 'past' : 'upcoming';

        $bookings = Booking::with('showtime.movie', 'showtime.screen.cinema', 'details.showtimeSeat.seat')
            ->where('user_id', auth()->id())
            ->whereHas('showtime', fn ($query) => $query->where('start_at', $tab === 'past' ? '<' : '>=', now()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('bookings.history', compact('bookings', 'tab'));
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

        // Chốt thanh toán thành công cho đơn đã khóa dòng; trả về 'paid' | 'expired' | 'unavailable'
    private function settle(Booking $lockedBooking, string $method, string $transactionCode): string
    {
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
            'payment_method' => $method,
            'transaction_code' => $transactionCode,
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
        DB::afterCommit(fn () => $this->mailTicket($lockedBooking));
        return 'paid';
    }

    // Gửi vé qua email sau khi lưu xong; lỗi gửi mail không được làm hỏng IPN
    private function mailTicket(Booking $booking): void
    {
        try {
            $booking->loadMissing('user', 'showtime.movie', 'showtime.screen.cinema', 'details');
            $to = $booking->customer_email ?: $booking->user?->email;
            if (!$to) {
                return;
            }

            $showtime = $booking->showtime;
            $link = URL::signedRoute('booking.ticket.scan', ['booking' => $booking]);

            Mail::raw(implode("\n", [
                'Cảm ơn bạn đã đặt vé tại CineBook!',
                '',
                'Mã đặt vé: ' . $booking->booking_code,
                'Phim: ' . $showtime->movie->title,
                'Rạp: ' . $showtime->screen->cinema->name . ' - ' . $showtime->screen->name,
                'Suất chiếu: ' . $showtime->start_at->format('d/m/Y H:i'),
                'Ghế: ' . $booking->details->pluck('seat_label')->join(', '),
                'Tổng tiền: ' . number_format((float) $booking->total_amount, 0, ',', '.') . 'đ',
                '',
                'Xem vé điện tử và mã QR: ' . $link,
            ]), fn ($message) => $message->to($to)->subject('Vé điện tử CineBook - ' . $booking->booking_code));
        } catch (\Throwable $e) {
            Log::warning('Không gửi được email vé', ['booking' => $booking->id, 'error' => $e->getMessage()]);
        }
    }
    
    private function afterSettle(string $paymentResult, Booking $booking)
    {
        if ($paymentResult === 'expired') {
            return redirect()->route('booking.history')
                ->with('error', 'Thời gian giữ ghế đã hết. Vui lòng chọn ghế lại.');
        }

        if ($paymentResult === 'unavailable') {
            return redirect()->route('booking.history')
                ->with('error', 'Ghế không còn được giữ cho đơn này. Vui lòng đặt lại.');
        }

        return redirect()->route('booking.ticket', $booking)
            ->with('success', 'Thanh toán thành công!');
    }

    // Thanh toán thất bại: đơn vẫn pending để thử lại hoặc hủy, kèm thông báo (FR-04, FR-08)
    private function markFailed(Booking $booking): void
    {
        $booking->update(['payment_status' => 'failed']);
        Notification::create([
            'user_id' => $booking->user_id,
            'title' => 'Thanh toán thất bại',
            'message' => 'Đơn ' . $booking->booking_code . ' chưa được thanh toán. Bạn có thể thử lại hoặc hủy đơn.',
            'type' => 'booking',
            'data' => ['booking_id' => $booking->id],
        ]);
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

        private function ticketPrice(Showtime $showtime, Seat $seat): float
    {
        return $this->pricing->price($showtime, in_array($seat->row_label, $this->vipRows($showtime), true));
    }

    private function vipRows(Showtime $showtime): array
    {
        $rows = Seat::where('screen_id', $showtime->screen_id)
            ->distinct()
            ->pluck('row_label')
            ->all();

        sort($rows, SORT_NATURAL);

        return array_slice($rows, 0, 3);
    }
}
