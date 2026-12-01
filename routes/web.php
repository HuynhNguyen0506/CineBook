
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    AuthController,
    MovieController,
    BookingController,
    ReviewController
};

use App\Http\Controllers\Admin\{
    DashboardController,
    MovieAdminController,
    ReviewAdminController,
    ShowtimeAdminController,
    CinemaAdminController,
    ScreenAdminController,
    SeatAdminController,
    BookingAdminController
};

// Trang chủ
Route::get('/', fn() => redirect()->route('movies.index'))->name('home');

// Phim
Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

// Đăng nhập và đăng ký
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');

    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->name('register.post');
});

// Đăng xuất
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Chức năng khách hàng
Route::middleware('auth')->group(function () {

    Route::get('/showtimes/{showtime}/seats', [BookingController::class, 'seats'])
        ->name('booking.seats');

    Route::post('/showtimes/{showtime}/book', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::get('/bookings/{booking}/payment', [BookingController::class, 'payment'])
        ->name('booking.payment');

    Route::post('/bookings/{booking}/pay', [BookingController::class, 'pay'])
        ->name('booking.pay');

    Route::get('/bookings/{booking}/ticket', [BookingController::class, 'ticket'])
        ->name('booking.ticket');

    Route::get('/my-bookings', [BookingController::class, 'history'])
        ->name('booking.history');

    Route::post('/movies/{movie}/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store');

    // Chức năng quản trị Admin
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Quản lý phim
        Route::resource('movies', MovieAdminController::class)->except('show');

        // Quản lý suất chiếu
        Route::resource('showtimes', ShowtimeAdminController::class)->except('show');

        // Quản lý rạp, phòng chiếu và ghế
        Route::resource('cinemas', CinemaAdminController::class)->except('show');
        Route::resource('screens', ScreenAdminController::class)->except('show');
        Route::resource('seats', SeatAdminController::class)->except('show');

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
    });
});
