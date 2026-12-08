<?php

use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\Client\NotificationController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Client\ReviewController;
use App\Http\Controllers\Client\EmailOtpController;
use Illuminate\Support\Facades\Route;

Route::middleware(['user'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'profile']) -> name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('edit.profile');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');

    Route::post('/email/verification-notification', [ProfileController::class, 'sendVerification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    Route::get('/email/verify/{id}/{hash}', [ProfileController::class, 'verifyEmail'])->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::get('/showtimes/{showtime}/seats', [BookingController::class, 'seats'])->name('booking.seats');

    Route::post('/showtimes/{showtime}/book', [BookingController::class, 'store'])->name('booking.store');

    Route::get('/bookings/{booking}/payment', [BookingController::class, 'payment'])->name('booking.payment');

    Route::post('/bookings/{booking}/pay', [BookingController::class, 'pay'])->name('booking.pay');

    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
    
    Route::get('/payment/vnpay/return', [BookingController::class, 'vnpayReturn'])->name('vnpay.return');

    Route::get('/bookings/{booking}/ticket', [BookingController::class, 'ticket'])->name('booking.ticket');

    Route::get('/my-bookings', [BookingController::class, 'history'])->name('booking.history');

    Route::post('/movies/{movie}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    Route::get('/profile/verify-otp',[ProfileController::class, 'verifyEmailPage'])->name('otp.page');
    Route::post('/profile/send-otp',[EmailOtpController::class, 'sendOtp'])->name('otp.send');
    Route::post('/profile/verify-otp',[EmailOtpController::class, 'verifyOtp'])->name('otp.verify');
});