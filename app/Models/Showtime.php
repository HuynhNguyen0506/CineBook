<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Showtime extends Model
{
    protected $fillable = ['movie_id', 'screen_id', 'start_at', 'end_at', 'base_price', 'status'];
    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime'];

    public function getStartsAtAttribute()
    {
        return $this->start_at;
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
    public function screen()
    {
        return $this->belongsTo(Screen::class);
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function showtimeSeats()
    {
        return $this->hasMany(ShowtimeSeat::class);
    }
}
