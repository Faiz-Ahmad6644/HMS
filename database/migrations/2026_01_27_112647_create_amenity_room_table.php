<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('amenity_room', function (Blueprint $table) {
        $table->id();
        // This links to the ID in the 'rooms' table
        $table->foreignId('room_id')->constrained()->onDelete('cascade');
        // This links to the ID in the 'amenities' table
        $table->foreignId('amenity_id')->constrained()->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amenity_room');
    }
};
