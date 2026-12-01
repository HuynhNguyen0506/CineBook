<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShowtimeSeat extends Model
{
    protected $fillable = [
        'showtime_id',
        'seat_id',
        'status',
        'held_by_user_id',
        'hold_token',
        'held_until',
    ];

    protected $casts = ['held_until' => 'datetime'];

    public function showtime()
    {
        return $this->belongsTo(Showtime::class);
    }

    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }
}
