<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'name',
        'email',
        'phone',
        'id_card_number',
        'address'
    ];

    // Each customer belongs to one hotel
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}