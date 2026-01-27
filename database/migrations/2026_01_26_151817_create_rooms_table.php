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
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        // Task 1: Link to Hotel
        $table->foreignId('hotel_id')->constrained('hotels')->onDelete('cascade');
        
        // Task 2: Define Room Details
        $table->string('room_number');
        $table->string('type'); // Suite, Deluxe, etc.
        $table->decimal('price', 10, 2); // 10 digits total, 2 after decimal
        
        // Task 3: Track Status
        $table->string('status')->default('available'); // available or booked
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
