<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['hotel_id', 'room_number', 'type', 'price', 'status'];

    // A Room can have MANY Bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // A Room can have MANY Amenities (and vice versa)
    public function amenities()
    {
        return $this->belongsToMany(Amenity::class);
    }
}
