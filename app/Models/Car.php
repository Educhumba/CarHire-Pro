<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'name',
        'type',
        'brand',
        'model',
        'year',
        'price_per_day',
        'image',
        'image_url',
        'plate_number',
        'chassis_number',
        'mileage',
        'transmission',
        'fuel_type',
        'location',
        'status',
        'description',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'year' => 'integer',
        'mileage' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->getRawOriginal('image_url') ?? $this->image ?? 'https://via.placeholder.com/300x200.png?text=Car';
    }
}