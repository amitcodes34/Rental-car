<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'year',
        'plate_number',
        'color',
        'price_per_day',
        'image',
        'status',
        'description',
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}
