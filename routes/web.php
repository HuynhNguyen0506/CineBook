<?php

// Kết nối các routes vào file web.php chính
require __DIR__.'/client.php';
require __DIR__.'/admin.php';
require __DIR__.'/auth.php';

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\ReviewController;
use App\Http\Controllers\Client\MovieController;

Route::get('/home', [HomeController::class, 'home'])->name('home.page');
Route::get('/', [HomeController::class, 'home'])->name('home');

// IPN do máy chủ VNPAY gọi: không đăng nhập, chỉ tin chữ ký
Route::get('/payment/vnpay/ipn', [BookingController::class, 'vnpayIpn'])->name('vnpay.ipn');

Route::get('/ticket/{booking}/scan', [BookingController::class, 'scan'])
    ->middleware('signed')
    ->name('booking.ticket.scan');

Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');

Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');