<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShowtimeSeat extends Model
{
    protected $guarded = [];

    protected $casts = ['held_until' => 'datetime'];

    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }
}