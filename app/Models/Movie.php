<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    public const VISIBLE_STATUSES = ['showing', 'now_showing', 'coming_soon', 'coming'];
    public const CURRENT_STATUSES = ['showing', 'now_showing'];

    public const AVAILABLE_GENRES = [
        'Tình cảm',
        'Hành động',
        'Khoa học viễn tưởng',
        'Hài',
        'Kinh dị',
        'Hoạt hình',
        'Phiêu lưu',
        'Tâm lý',
        'Gia đình',
    ];

    protected $fillable = [
        'title',
        'slug',
        'description',
        'duration_minutes',
        'genre',
        'language',
        'director',
        'cast_members',
        'release_date',
        'poster_path',
        'trailer_url',
        'status',
        'age_rating',
    ];

    protected $casts = [
        'release_date' => 'date',
        'duration_minutes' => 'integer',
        'cast_members' => 'array',
    ];

    public function getDurationAttribute(): ?int
    {
        return $this->duration_minutes;
    }

    public function setDurationAttribute(int $duration): void
    {
        $this->attributes['duration_minutes'] = $duration;
    }

    public function getPosterAttribute(): ?string
    {
        return $this->poster_path;
    }

    public function isCurrentlyShowing(): bool
    {
        return in_array($this->status, self::CURRENT_STATUSES, true);
    }

    public function setPosterAttribute(?string $poster): void
    {
        $this->attributes['poster_path'] = $poster;
    }

    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
