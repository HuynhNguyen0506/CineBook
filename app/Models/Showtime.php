<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Showtime extends Model
{
    protected $fillable = ['movie_id', 'screen_id', 'starts_at', 'base_price', 'status'];
    protected $casts = ['starts_at' => 'datetime'];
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
}
