<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'showtime_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'subtotal',
        'discount_amount',
        'total_amount',
        'status',
        'payment_status',
        'payment_method',
        'transaction_code',
        'paid_at',
        'expires_at',
        'confirmed_at',
        'cancelled_at',
        'notes',
    ];
    protected $casts = [
        'paid_at' => 'datetime',
        'expires_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function showtime()
    {
        return $this->belongsTo(Showtime::class);
    }
    public function details()
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function tickets()
    {
        return $this->hasManyThrough(Ticket::class, BookingDetail::class);
    }
}
