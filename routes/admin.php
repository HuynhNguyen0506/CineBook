<?php

use App\Http\Controllers\Admin\CinemaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\PricingController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ShowtimeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard']) -> name('dashboard');

    Route::get('/cinemas', [CinemaController::class, 'cinemas']) -> name('cinemas');
    Route::post('/cinemas', [CinemaController::class, 'createCinemas']) -> name('create.cinemas');
    Route::put('/cinemas', [CinemaController::class, 'updateCinemas']) -> name('update.cinemas');

    Route::get('/movies', [MovieController::class, 'movies']) -> name('movies');
    Route::post('/movies', [MovieController::class, 'createMovies']) -> name('create.movies');
    Route::put('/movies', [MovieController::class, 'updateMovies']) -> name('update.movies');

    Route::get('/showtimes', [ShowtimeController::class, 'showtimes']) -> name('showtimes');
    Route::post('/showtimes', [ShowtimeController::class, 'createShowtimes']) -> name('create.showtimes');
    Route::put('/showtimes', [ShowtimeController::class, 'updateShowtimes']) -> name('update.showtimes');

    Route::get('/pricing', [PricingController::class, 'pricing']) -> name('pricing');

    Route::get('/reports', [ReportController::class, 'reports']) -> name('reports');

    Route::get('/reviews', [ReviewController::class, 'reviews']) -> name('reviews');

});
