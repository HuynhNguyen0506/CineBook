<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['user_id', 'showtime_id', 'booking_code', 'total_amount', 'status', 'payment_method', 'paid_at'];
    protected $casts = ['paid_at' => 'datetime'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function showtime()
    {
        return $this->belongsTo(Showtime::class);
    }
    public function seats()
    {
        return $this->belongsToMany(Seat::class, 'booking_seats')->withPivot('price');
    }
}
