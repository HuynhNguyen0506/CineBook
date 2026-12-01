<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    // Việc 19: danh sách Vé sắp chiếu / Vé đã xem
    public function index(Request $request)
    {
        [$upcoming, $past] = DB::table('bookings')
            ->join('showtimes', 'showtimes.id', '=', 'bookings.showtime_id')
            ->join('movies', 'movies.id', '=', 'showtimes.movie_id')
            ->join('screens', 'screens.id', '=', 'showtimes.screen_id')
            ->join('cinemas', 'cinemas.id', '=', 'screens.cinema_id')
            ->where('bookings.user_id', $request->user()->id)
            ->where('bookings.status', 'confirmed')
            ->orderBy('showtimes.start_at')
            ->get(['bookings.id', 'bookings.booking_code', 'bookings.total_amount', 'movies.title', 'cinemas.name as cinema', 'showtimes.start_at'])
            ->map(function ($t) {
                $t->start_at = Carbon::parse($t->start_at);

                return $t;
            })
            ->partition(fn ($t) => now()->lt($t->start_at));

        return view('client.tickets.index', ['upcoming' => $upcoming, 'past' => $past->reverse()]);
    }

    // Việc 19: e-ticket
    public function show(Request $request, Booking $booking, BookingService $bookings)
    {
        abort_unless((int) $booking->user_id === (int) $request->user()->id && $booking->status === 'confirmed', 404);

        return view('client.tickets.detail', [
            'booking' => $booking->load('details.ticket'),
            'info' => $bookings->showtimeInfo($booking->showtime_id),
        ]);
    }
}