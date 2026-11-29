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

Route::middleware(['user'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'profile']) -> name('profile');
    Route::put('/profile', [ProfileController::class, 'editProfile']) -> name('edit.profile');

    Route::get('/checkout', [BookingController::class, 'checkout']) -> name('checkout');
    Route::get('/payment', [BookingController::class, 'payment']) -> name('payment');
    Route::get('/seats', [BookingController::class, 'seats']) -> name('seats');
    Route::get('/showtimes', [BookingController::class, 'showtimes']) -> name('showtimes');

    Route::get('/tickets', [TicketController::class, 'tickets']) -> name('tickets');
    Route::get('/ticket-detail/{token}', [TicketController::class, 'ticketDetail']) -> name('ticket.detail');

    Route::get('/notifications', [NotificationController::class, 'notifications']) -> name('notifications');
});