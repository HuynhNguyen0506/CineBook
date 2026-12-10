<?php

namespace App\Services;

use App\Models\Pricing;
use App\Models\Showtime;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

// BR-03: giá cuối = giá suất chiếu × các hệ số ngày/giờ + phụ thu hạng ghế.
class PricingService
{
    private ?Collection $rules = null;

    public function price(Showtime $showtime, bool $isVip): float
    {
        $screen = $showtime->screen;
        $basePrice = (float) $showtime->base_price;
        $seatSurcharge = $isVip
            ? max(0, (float) ($screen->vip_seat_price ?? 120000) - (float) ($screen->regular_seat_price ?? 90000))
            : 0;
        $dynamicFactor = 1.0;
        $ruleSurcharge = 0.0;

        foreach ($this->rules() as $rule) {
            if (! $this->matches($rule, $showtime->start_at, $isVip)) {
                continue;
            }

            if ($rule->adjustment_type === 'percentage') {
                $dynamicFactor *= 1 + (float) $rule->adjustment_value / 100;
            } else {
                $ruleSurcharge += (float) $rule->adjustment_value;
            }
        }

        return round($basePrice * $dynamicFactor + $seatSurcharge + $ruleSurcharge);
    }

    private function rules(): Collection
    {
        // nạp một lần cho cả request: sơ đồ ghế gọi price() cho từng ghế
        return $this->rules ??= Pricing::where('is_active', true)
            ->orderByDesc('priority')
            ->orderBy('id')
            ->get();
    }

    private function matches(Pricing $rule, Carbon $start, bool $isVip): bool
    {
        $date = $start->toDateString();
        $time = $start->format('H:i:s');

        if ($rule->valid_from && $rule->valid_from->toDateString() > $date) {
            return false;
        }
        if ($rule->valid_until && $rule->valid_until->toDateString() < $date) {
            return false;
        }
        if ($rule->seat_type === 'vip' && ! $isVip) {
            return false;
        }
        if ($rule->seat_type === 'standard' && $isVip) {
            return false;
        }
        if ($rule->seat_type === 'couple') {
            return false; // chưa có ghế đôi trong sơ đồ
        }
        if ($rule->day_type === 'weekend' && ! $start->isWeekend()) {
            return false;
        }
        if ($rule->day_type === 'weekday' && $start->isWeekend()) {
            return false;
        }
            if ($rule->start_time && $rule->end_time && $rule->start_time !== $rule->end_time) {
            $from = $rule->start_time;
            $to = $rule->end_time;
            // khung giờ qua nửa đêm, ví dụ 22:00 → 02:00
            $inWindow = $from <= $to ? ($time >= $from && $time < $to) : ($time >= $from || $time < $to);
            if (! $inWindow) {
                return false;
            }
        }

        return true;
    }
}
