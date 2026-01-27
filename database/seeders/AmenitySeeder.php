<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Amenity;

class AmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run()
{
    $amenities = [
        ['name' => 'Free WiFi'],
        ['name' => 'Air Conditioning'],
        ['name' => 'Smart TV'],
        ['name' => 'Mini Bar'],
        ['name' => 'Room Service'],
        ['name' => 'Geyser/Hot Water'],
    ];

    foreach ($amenities as $amenity) {
        Amenity::create($amenity);
    }
}
}
