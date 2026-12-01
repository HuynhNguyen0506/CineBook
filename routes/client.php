<?php

use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\MovieController;
use App\Http\Controllers\Client\NotificationController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Client\ReviewController;
use App\Http\Controllers\Client\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/home', [HomeController::class, 'home']) -> name('home');
Route::get('/', [HomeController::class, 'home']) -> name('home');

Route::get('/movies', [MovieController::class, 'movies']) -> name('movies');
Route::get('/movie-detail/{token}', [MovieController::class, 'movieDetail']) -> name('movie.detail');

Route::get('/reviews', [ReviewController::class, 'reviews']) -> name('reviews');

// Đặt vé: chọn suất chiếu (B gắn nút "Đặt vé" ở trang chi tiết phim vào route này)
Route::get('/movies/{movie}/showtimes', [BookingController::class, 'showtimes'])->whereNumber('movie')->name('booking.showtimes');

Route::middleware(['user'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'profile']) -> name('profile');
    Route::put('/profile', [ProfileController::class, 'editProfile']) -> name('edit.profile');

    // Đặt vé & vé điện tử (C)
    Route::get('/showtimes/{showtime}/seats', [BookingController::class, 'seats'])->name('booking.seats');
    Route::post('/showtimes/{showtime}/hold', [BookingController::class, 'hold'])->name('booking.hold');
    Route::get('/bookings/{booking}/payment', [BookingController::class, 'payment'])->name('booking.payment');
    Route::post('/bookings/{booking}/pay', [BookingController::class, 'pay'])->name('booking.pay');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{booking}', [TicketController::class, 'show'])->name('tickets.show');

    Route::get('/notifications', [NotificationController::class, 'notifications']) -> name('notifications');
});