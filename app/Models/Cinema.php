<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cinema extends Model
{
    protected $fillable = ['name', 'slug', 'address', 'city', 'city_id', 'phone', 'email', 'description', 'image_path', 'status'];

    public function screens()
    {
        return $this->hasMany(Screen::class);
    }
}
