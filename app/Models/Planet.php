<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Planet extends Model
{
    protected $fillable = [
        'name',
        'nickname',
        'position',
        'type',
        'diameter_km',
        'distance_from_sun_km',
        'description',
        'detailed_info',
        'moons',
        'temperature_celsius',
        'color',
        'image_url'
    ];

    protected $casts = [
        'diameter_km' => 'float',
        'distance_from_sun_km' => 'float',
        'temperature_celsius' => 'float',
    ];
}
