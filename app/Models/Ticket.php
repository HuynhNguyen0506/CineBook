<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $guarded = [];

    protected $casts = ['issued_at' => 'datetime', 'used_at' => 'datetime'];
}