<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Movie,Cinema,Showtime,Booking,Review};
use App\Http\Controllers\Admin\ShowtimeAdminController;
class DashboardController extends Controller {public function index(){return view('admin.dashboard', ['movies'=>Movie::count(),'cinemas'=>Cinema::count(),'showtimes'=>Showtime::count(),'bookings'=>Booking::where('payment_status','paid')->count(),'revenue'=>Booking::where('payment_status','paid')->sum('total_amount'),'reviews'=>Review::where('status','pending')->count()]);}}
