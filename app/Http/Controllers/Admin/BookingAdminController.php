<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cinema;
use Illuminate\Http\Request;

class BookingAdminController extends Controller
{
    // Danh sách đặt vé
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'status' => 'nullable|string|max:30',
            'payment_status' => 'nullable|string|max:30',
            'cinema_id' => 'nullable|integer|exists:cinemas,id',
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d',
        ]);

        $bookingStatuses = Booking::query()
            ->whereNotNull('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');
        $paymentStatuses = Booking::query()
            ->whereNotNull('payment_status')
            ->distinct()
            ->orderBy('payment_status')
            ->pluck('payment_status');

        $query = Booking::with([
            'user',
            'showtime.movie',
            'showtime.screen.cinema',
            'details'
        ])->latest();

        // Tìm kiếm
        if (!empty($filters['q'])) {
            $keyword = trim($filters['q']);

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
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (!empty($filters['cinema_id'])) {
            $query->whereHas('showtime.screen', function ($screenQuery) use ($filters) {
                $screenQuery->where('cinema_id', $filters['cinema_id']);
            });
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $bookings = $query->paginate(15)->withQueryString();
        $cinemas = Cinema::orderBy('name')->get(['id', 'name']);

        return view('admin.bookings.index', compact(
            'bookings',
            'cinemas',
            'bookingStatuses',
            'paymentStatuses'
        ));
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
