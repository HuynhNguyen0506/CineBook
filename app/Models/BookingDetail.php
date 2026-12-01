<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingDetail extends Model
{
    protected $fillable = [
        'booking_id',
        'showtime_seat_id',
        'seat_label',
        'seat_type',
        'unit_price',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function showtimeSeat()
    {
        return $this->belongsTo(ShowtimeSeat::class);
    }

    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }
}
