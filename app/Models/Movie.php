<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    const AVAILABLE_TAGS = [
        'Tình cảm',
        'Hành động',
        'Khoa học viễn tưởng',
        'Anime',
        '3D',
        'Hài',
        'Kinh dị',
        'Hoạt hình',
        'Phiêu lưu',
        'Tâm lý',
        'Gia đình'
    ];

    protected $fillable = [
        'title',
        'slug',
        'description',
        'genre',
        'duration',
        'release_date',
        'poster',
        'trailer_url',
        'status',
        'tags'
    ];

    protected $casts = [
        'release_date' => 'date',
        'tags' => 'array'
    ];

    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
