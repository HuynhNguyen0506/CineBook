<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Movie extends Model
{
    public const VISIBLE_STATUSES = ['showing', 'now_showing', 'coming_soon', 'coming'];
    public const CURRENT_STATUSES = ['showing', 'now_showing'];

    public const AVAILABLE_GENRES = [
        'Tình cảm',
        'Hành động',
        'Khoa học viễn tưởng',
        'Hài',
        'Chính kịch',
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

    public function getAgeRatingLabelAttribute(): ?string
    {
        return match (strtoupper(trim((string) $this->age_rating))) {
            'C18' => '18+',
            'C16' => '16+',
            'C13' => '13+',
            default => null,
        };
    }

    public function getAgeRatingToneAttribute(): ?string
    {
        return match ($this->age_rating_label) {
            '18+' => '18',
            '16+' => '16',
            '13+' => '13',
            default => null,
        };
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

        protected function trailerEmbedUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->trailer_url) {
                return null;
            }

            preg_match(
                '~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~',
                $this->trailer_url,
                $m
            );

            return isset($m[1]) ? 'https://www.youtube-nocookie.com/embed/' . $m[1] : null;
        });
    }
}
