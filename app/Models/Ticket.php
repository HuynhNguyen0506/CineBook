<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'booking_detail_id',
        'ticket_code',
        'qr_code_path',
        'status',
        'issued_at',
        'used_at',
        'checked_in_by',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function bookingDetail()
    {
        return $this->belongsTo(BookingDetail::class);
    }
}
