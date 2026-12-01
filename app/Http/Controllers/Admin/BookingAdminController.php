<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingAdminController extends Controller
{
    // Danh sách đặt vé
    public function index(Request $request)
    {
        $query = Booking::with([
            'user',
            'showtime.movie',
            'showtime.screen.cinema',
            'details'
        ])->latest();

        // Tìm kiếm
        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($builder) use ($keyword) {
                $builder->where('booking_code', 'like', "%{$keyword}%")

                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    })

                    ->orWhereHas('showtime.movie', function ($movieQuery) use ($keyword) {
                        $movieQuery->where('title', 'like', "%{$keyword}%");
                    });
            });
        }

        // Lọc trạng thái
        if (
            $request->filled('status') &&
            in_array($request->status, ['pending', 'paid', 'cancelled'], true)
        ) {
            if ($request->status === 'paid') {
                $query->where('payment_status', 'paid');
            } else {
                $query->where('status', $request->status);
            }
        }

        $bookings = $query->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    // Chi tiết vé
    public function show(Booking $booking)
    {
        $booking->load([
            'user',
            'showtime.movie',
            'showtime.screen.cinema',
            'details'
        ]);

        return view('admin.bookings.show', compact('booking'));
    }
}
