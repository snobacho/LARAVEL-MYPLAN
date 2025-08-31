<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CityRoute extends Model
{
    use HasFactory;

    protected $fillable = ['city_from', 'city_to', 'travel_time'];

    // ურთიერთობა City-თან
    public function fromCity()
    {
        return $this->belongsTo(City::class, 'city_from');
    }

    public function toCity()
    {
        return $this->belongsTo(City::class, 'city_to');
    }

    // landmarks - many-to-many
    public function landmarks()
    {
        return $this->belongsToMany(Landmark::class, 'city_route_landmark');
    }
}
