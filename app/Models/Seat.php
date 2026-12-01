<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    protected $fillable = ['screen_id', 'row_label', 'seat_number', 'seat_type', 'status'];

    public function getTypeAttribute(): ?string
    {
        return $this->seat_type;
    }

    public function setTypeAttribute(string $type): void
    {
        $this->attributes['seat_type'] = $type;
    }

    public function screen()
    {
        return $this->belongsTo(Screen::class);
    }

    public function showtimeSeats()
    {
        return $this->hasMany(ShowtimeSeat::class);
    }

}
