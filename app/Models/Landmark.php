<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Landmark extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'main_image', 'gallery', 'price', 'duration', 'travel_time', 'google_place_id'];

    protected $casts = [
        'gallery' => 'array',
    ];

    public function routes()
    {
        return $this->belongsToMany(CityRoute::class, 'city_route_landmark');
    }
}
