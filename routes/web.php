<?php

// Kết nối các routes vào file web.php chính
require __DIR__.'/client.php';
require __DIR__.'/admin.php';
require __DIR__.'/auth.php';

use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\Client\CatalogController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\MovieController;
use App\Http\Controllers\Client\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/home', [HomeController::class, 'home'])->name('home.page');
Route::get('/', [HomeController::class, 'home'])->name('home');

// IPN do máy chủ VNPAY gọi: không đăng nhập, chỉ tin chữ ký
Route::get('/payment/vnpay/ipn', [BookingController::class, 'vnpayIpn'])->name('vnpay.ipn');

Route::get('/ticket/{booking}/scan', [BookingController::class, 'scan'])
    ->middleware('signed')
    ->name('booking.ticket.scan');

Route::get('/showtimes', [CatalogController::class, 'showtimes'])->name('showtimes.index');
Route::get('/cinemas', [CatalogController::class, 'cinemas'])->name('cinemas.index');
Route::get('/actors', [CatalogController::class, 'actors'])->name('actors.index');
Route::get('/actors/{actor}', [CatalogController::class, 'showActor'])->name('actors.show');

Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');

Route::get('/movie-trailers/{filename}', [MovieController::class, 'trailer'])->name('movies.trailer');

Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
