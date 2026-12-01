<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MovieAdminController;
use App\Http\Controllers\Admin\ShowtimeAdminController;
use App\Http\Controllers\Admin\CinemaAdminController;
use App\Http\Controllers\Admin\ScreenAdminController;
use App\Http\Controllers\Admin\SeatAdminController;
use App\Http\Controllers\Admin\BookingAdminController;
use App\Http\Controllers\Admin\ReviewAdminController;
use App\Http\Controllers\Admin\PricingAdminController;
use App\Http\Controllers\Admin\ReportAdminController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'login'])->name('login');
    Route::post('login', [AdminAuthController::class, 'submitLogin'])->name('submit');

    Route::middleware(['admin'])->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Quản lý phim
        Route::resource('movies', MovieAdminController::class)->except('show');

        // Quản lý suất chiếu
        Route::resource('showtimes', ShowtimeAdminController::class)->except('show');

        // Quản lý rạp, phòng chiếu và ghế
        Route::resource('cinemas', CinemaAdminController::class)->except('show');
        Route::resource('screens', ScreenAdminController::class)->except('show');
        Route::resource('seats', SeatAdminController::class)->except('show');
        Route::get('pricing', [PricingAdminController::class, 'index'])->name('pricing.index');
        Route::post('pricing', [PricingAdminController::class, 'store'])->name('pricing.store');
        Route::put('pricing/{pricing}', [PricingAdminController::class, 'update'])->name('pricing.update');
        Route::delete('pricing/{pricing}', [PricingAdminController::class, 'destroy'])->name('pricing.destroy');
        Route::get('reports', [ReportAdminController::class, 'index'])->name('reports.index');

        // Quản lý đặt vé
        Route::get('/bookings', [BookingAdminController::class, 'index'])
            ->name('bookings.index');

        Route::get('/bookings/{booking}', [BookingAdminController::class, 'show'])
            ->name('bookings.show');

        // Quản lý đánh giá
        Route::get('/reviews', [ReviewAdminController::class, 'index'])
            ->name('reviews.index');

        Route::patch('/reviews/{review}', [ReviewAdminController::class, 'update'])
            ->name('reviews.update');
        Route::delete('/reviews/{review}', [ReviewAdminController::class, 'destroy'])
            ->name('reviews.destroy');

    }); 
});
