<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Showtime extends Model
{
    public const WEEKDAYS = [
        1 => 'Thứ Hai',
        2 => 'Thứ Ba',
        3 => 'Thứ Tư',
        4 => 'Thứ Năm',
        5 => 'Thứ Sáu',
        6 => 'Thứ Bảy',
        7 => 'Chủ nhật',
    ];

    protected $fillable = ['movie_id', 'screen_id', 'start_at', 'end_at', 'base_price', 'status'];
    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime'];

    public function getStartsAtAttribute()
    {
        return $this->start_at;
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
    public function screen()
    {
        return $this->belongsTo(Screen::class);
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function showtimeSeats()
    {
        return $this->hasMany(ShowtimeSeat::class);
    }

    public function scopeOnWeekday(Builder $query, int $weekday): Builder
    {
        $expression = match (DB::connection()->getDriverName()) {
            'mysql', 'mariadb' => '(WEEKDAY(showtimes.start_at) + 1)',
            'sqlite' => '(((CAST(strftime(\'%w\', showtimes.start_at) AS INTEGER) + 6) % 7) + 1)',
            'pgsql' => 'EXTRACT(ISODOW FROM showtimes.start_at)',
            default => throw new \RuntimeException('Weekday filtering is not supported by this database driver.'),
        };

        return $query->whereRaw($expression . ' = ?', [$weekday]);
    }
}
