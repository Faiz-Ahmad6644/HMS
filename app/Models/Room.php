<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    // This allows Laravel to save data into these columns
   protected $fillable = [
    'hotel_id',
    'room_number',
    'type',
    'price',
    'floor',       
    'status',
];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    // Inside the Room class
public function amenities()
{
    // This tells Laravel that Room and Amenity are linked via the pivot table
    return $this->belongsToMany(Amenity::class);
}
}
