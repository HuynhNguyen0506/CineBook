<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReportAdminController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'period' => 'nullable|in:daily,weekly,monthly',
        ]);
        $period = $validated['period'] ?? 'monthly';
        $now = now();

        if ($period === 'daily') {
            $start = $now->copy()->startOfDay();
            $end = $now->copy()->endOfDay();
            $keys = range(0, 23);
            $labels = array_map(fn (int $hour) => sprintf('%02d:00', $hour), $keys);
            $keyFor = fn ($paidAt) => (int) $paidAt->format('G');
        } elseif ($period === 'weekly') {
            $start = $now->copy()->startOfWeek();
            $end = $now->copy()->endOfWeek();
            $keys = [];
            $labels = [];
            for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
                $keys[] = $day->format('Y-m-d');
                $labels[] = $day->format('d/m');
            }
            $keyFor = fn ($paidAt) => $paidAt->format('Y-m-d');
        } else {
            $start = $now->copy()->startOfMonth();
            $end = $now->copy()->endOfMonth();
            $keys = range(1, $now->daysInMonth);
            $labels = array_map(fn (int $day) => sprintf('%02d/%02d', $day, $now->month), $keys);
            $keyFor = fn ($paidAt) => (int) $paidAt->format('j');
        }

        $bookings = Booking::where('payment_status', 'paid')
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$start, $end])
            ->get(['paid_at', 'total_amount']);
        $grouped = $bookings->groupBy(fn (Booking $booking) => $keyFor($booking->paid_at));
        $rows = collect($keys)->map(function ($key, $index) use ($grouped, $labels) {
            $items = $grouped->get($key, collect());

            return [
                'label' => $labels[$index],
                'bookings' => $items->count(),
                'revenue' => $items->sum('total_amount'),
            ];
        });

        return view('admin.reports.index', [
            'period' => $period,
            'start' => $start,
            'end' => $end,
            'rows' => $rows,
            'bookingCount' => $bookings->count(),
            'revenue' => $bookings->sum('total_amount'),
        ]);
    }
}
