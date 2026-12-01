<?php

namespace App\Services;

use App\Models\Showtime;

class PricingService
{
    public function price(Showtime $showtime, string $seatType): float
    {
        $surcharge = ['Gold' => 0, 'Platinum' => 20000, 'Box' => 50000];

        return (float) $showtime->base_price + ($surcharge[$seatType] ?? 0);
    }
}