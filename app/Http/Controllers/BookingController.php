<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Seat;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function seats(Showtime $showtime)
    {
        $showtime->load('movie', 'screen.cinema', 'screen.seats');
        $taken = DB::table('booking_seats')->join('bookings', 'bookings.id', '=', 'booking_seats.booking_id')->where('bookings.showtime_id', $showtime->id)->whereIn('bookings.status', ['pending', 'paid'])->pluck('booking_seats.seat_id')->all();
        return view('bookings.seats', compact('showtime', 'taken'));
    }
    public function store(Request $r, Showtime $showtime)
    {
        $data = $r->validate(['seats' => 'required|array|min:1|max:10', 'seats.*' => 'integer|distinct|exists:seats,id']);
        $booking = DB::transaction(function () use ($data, $showtime) {
            $seatIds = $data['seats'];
            $seats = Seat::where('screen_id', $showtime->screen_id)->whereIn('id', $seatIds)->lockForUpdate()->get();
            if ($seats->count() != count($seatIds)) abort(422, 'Ghế không hợp lệ.');
            $taken = DB::table('booking_seats')->join('bookings', 'bookings.id', '=', 'booking_seats.booking_id')->where('bookings.showtime_id', $showtime->id)->whereIn('bookings.status', ['pending', 'paid'])->whereIn('booking_seats.seat_id', $seatIds)->exists();
            if ($taken) abort(409, 'Một hoặc nhiều ghế vừa được người khác đặt.');
            $total = $seats->sum(fn($s) => $showtime->base_price + ($s->type === 'vip' ? 30000 : 0));
            $b = Booking::create(['user_id' => auth()->id(), 'showtime_id' => $showtime->id, 'booking_code' => 'CB' . strtoupper(Str::random(8)), 'total_amount' => $total, 'status' => 'pending']);
            foreach ($seats as $seat) $b->seats()->attach($seat->id, ['price' => $showtime->base_price + ($seat->type === 'vip' ? 30000 : 0)]);
            return $b;
        });
        return redirect()->route('booking.payment', $booking);
    }
    public function payment(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        $booking->load('showtime.movie', 'showtime.screen.cinema', 'seats');
        return view('bookings.payment', compact('booking'));
    }
    public function pay(Request $r, Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        if ($booking->status === 'paid') return redirect()->route('booking.ticket', $booking);
        $r->validate(['method' => 'required|in:demo']);
        $booking->update(['status' => 'paid', 'payment_method' => 'demo', 'paid_at' => now()]);
        return redirect()->route('booking.ticket', $booking)->with('success', 'Thanh toán mô phỏng thành công!');
    }
    public function ticket(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        $booking->load('user', 'showtime.movie', 'showtime.screen.cinema', 'seats');
        return view('bookings.ticket', compact('booking'));
    }
    public function history()
    {
        $bookings = Booking::with('showtime.movie', 'showtime.screen.cinema', 'seats')->where('user_id', auth()->id())->latest()->paginate(10);
        return view('bookings.history', compact('bookings'));
    }
}
