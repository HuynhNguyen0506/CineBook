<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Showtime;
use App\Services\BookingService;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function __construct(private BookingService $bookings) {}

    // Việc 13: chọn Rạp → Ngày → Giờ cho một phim (chưa đăng nhập cũng xem được)
    public function showtimes(int $movie)
    {
        $movieRow = DB::table('movies')->whereNull('deleted_at')->where('id', $movie)->first();
        abort_unless($movieRow, 404);

        $groups = DB::table('showtimes')
            ->join('screens', 'screens.id', '=', 'showtimes.screen_id')
            ->join('cinemas', 'cinemas.id', '=', 'screens.cinema_id')
            ->where('showtimes.movie_id', $movie)
            ->where('showtimes.status', 'scheduled')
            ->where('showtimes.start_at', '>', now())
            ->orderBy('cinemas.name')
            ->orderBy('showtimes.start_at')
            ->get(['showtimes.id', 'showtimes.start_at', 'cinemas.name as cinema', 'cinemas.city', 'screens.name as screen'])
            ->map(function ($s) {
                $s->start_at = Carbon::parse($s->start_at);

                return $s;
            })
            ->groupBy(fn ($s) => "{$s->cinema} ({$s->city})")
            ->map(fn ($list) => $list->groupBy(fn ($s) => $s->start_at->format('d/m/Y')));

        return view('client.booking.showtimes', ['movie' => $movieRow, 'groups' => $groups]);
    }

    // Việc 14: sơ đồ ghế
    public function seats(Showtime $showtime, PricingService $pricing)
    {
        $this->ensureBookable($showtime);
        $this->bookings->ensureSeats($showtime);

        $rows = DB::table('showtime_seats as ss')
            ->join('seats as s', 's.id', '=', 'ss.seat_id')
            ->where('ss.showtime_id', $showtime->id)
            ->orderBy('s.row_label')
            ->orderBy('s.seat_number')
            ->get(['s.id', 's.row_label', 's.seat_number', 's.seat_type', 'ss.status', 'ss.held_until'])
            ->map(function ($s) {
                $s->taken = $s->status === 'booked' || ($s->status === 'held' && now()->lt($s->held_until));

                return $s;
            })
            ->groupBy('row_label');

        $prices = collect(['Gold', 'Platinum', 'Box'])
            ->mapWithKeys(fn ($type) => [$type => $pricing->price($showtime, $type)]);

        return view('client.booking.seats', [
            'showtime' => $showtime,
            'info' => $this->bookings->showtimeInfo($showtime->id),
            'rows' => $rows,
            'prices' => $prices,
        ]);
    }

    // Việc 15: giữ ghế, chống 2 người đặt trùng
    public function hold(Request $request, Showtime $showtime)
    {
        $data = $request->validate([
            'seats' => 'required|array|min:1|max:8',
            'seats.*' => 'integer|distinct',
        ], [
            'seats.required' => 'Vui lòng chọn ít nhất 1 ghế.',
            'seats.max' => 'Mỗi lần đặt tối đa 8 ghế.',
        ]);
        $this->ensureBookable($showtime);

        $booking = $this->bookings->hold($request->user(), $showtime, $data['seats']);

        return redirect()->route('booking.payment', $booking);
    }

    // Việc 16 + 17: tóm tắt đơn và thanh toán giả lập
    public function payment(Request $request, Booking $booking)
    {
        $this->authorizeOwner($request, $booking);

        if ($booking->status === 'confirmed') {
            return redirect()->route('tickets.show', $booking);
        }
        if ($booking->status === 'pending' && $booking->expires_at->isPast()) {
            $this->bookings->release($booking, 'expired');
            $booking->status = 'expired';
        }
        if ($booking->status !== 'pending') {
            return redirect()->route('booking.seats', $booking->showtime_id)
                ->with('error', 'Đơn đã hủy hoặc hết thời gian giữ ghế, vui lòng chọn lại.');
        }

        return view('client.booking.payment', [
            'booking' => $booking->load('details'),
            'info' => $this->bookings->showtimeInfo($booking->showtime_id),
        ]);
    }

    // Việc 17 + 18 + 19: kết quả thanh toán
    public function pay(Request $request, Booking $booking)
    {
        $this->authorizeOwner($request, $booking);
        if ($booking->status !== 'pending') {
            return redirect()->route('booking.payment', $booking);
        }

        $result = $request->validate(['result' => 'required|in:success,fail'])['result'];

        if ($result === 'fail') {
            $this->bookings->fail($booking);

            return back()->with('error', 'Thanh toán thất bại. Bạn có thể thử lại hoặc hủy đơn.');
        }

        if (! $this->bookings->confirm($booking)) {
            return redirect()->route('booking.seats', $booking->showtime_id)
                ->with('error', 'Hết thời gian giữ ghế, vui lòng chọn lại.');
        }

        return redirect()->route('tickets.show', $booking)->with('success', 'Đặt vé thành công!');
    }

    // Việc 18: hủy đơn và nhả ghế
    public function cancel(Request $request, Booking $booking)
    {
        $this->authorizeOwner($request, $booking);
        if ($booking->status === 'pending') {
            $this->bookings->release($booking, 'cancelled');
        }

        return redirect()->route('booking.seats', $booking->showtime_id)->with('success', 'Đã hủy đơn và nhả ghế.');
    }

    private function authorizeOwner(Request $request, Booking $booking): void
    {
        abort_unless((int) $booking->user_id === (int) $request->user()->id, 403);
    }

    private function ensureBookable(Showtime $showtime): void
    {
        abort_unless($showtime->status === 'scheduled' && now()->lt($showtime->start_at), 404);
    }
}