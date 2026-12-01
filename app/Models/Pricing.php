<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    protected $table = 'pricing_rules';

    protected $fillable = [
        'name',
        'seat_type',
        'day_type',
        'start_time',
        'end_time',
        'adjustment_type',
        'adjustment_value',
        'priority',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected $casts = [
        'adjustment_value' => 'decimal:2',
        'priority' => 'integer',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];
}
