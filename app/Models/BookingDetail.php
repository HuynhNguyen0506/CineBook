<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingDetail extends Model
{
    protected $guarded = [];

    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }
}