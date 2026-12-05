<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Screen extends Model
{
    protected $fillable = [
        'cinema_id',
        'name',
        'regular_seat_price',
        'vip_seat_price',
        'screen_type',
        'status',
    ];

    public function getCapacityAttribute(): int
    {
        return $this->seats_count ?? $this->seats()->count();
    }

    public function cinema()
    {
        return $this->belongsTo(Cinema::class);
    }

    public function seats()
    {
        return $this->hasMany(Seat::class);
    }

    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }
}
