<?php

use App\Models\Booking;
use App\Models\Notification;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('app:send-showtime-reminders', function () {
    $start = now()->addHours(2);
    $end = $start->copy()->addMinute();
    $bookings = Booking::with(['showtime.movie'])
        ->where('payment_status', 'paid')
        ->whereHas('showtime', function ($showtimes) use ($start, $end) {
            $showtimes->whereIn('status', ['scheduled', 'active'])
                ->whereBetween('start_at', [$start, $end]);
        })
        ->get();

    $sent = 0;
    foreach ($bookings as $booking) {
        $alreadySent = Notification::where('user_id', $booking->user_id)
            ->where('type', 'reminder')
            ->where('data->booking_id', $booking->id)
            ->exists();

        if ($alreadySent) {
            continue;
        }

        Notification::create([
            'user_id' => $booking->user_id,
            'title' => 'Suất chiếu sắp bắt đầu',
            'message' => $booking->showtime->movie->title . ' sẽ bắt đầu lúc '
                . $booking->showtime->start_at->format('H:i')
                . '. Mã đặt vé: ' . $booking->booking_code . '.',
            'type' => 'reminder',
            'data' => ['booking_id' => $booking->id],
        ]);
        $sent++;
    }

    $this->info("Đã gửi {$sent} thông báo nhắc lịch.");
})->purpose('Send reminders two hours before showtime');

Schedule::command('app:send-showtime-reminders')
    ->everyMinute()
    ->withoutOverlapping();
