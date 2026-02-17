<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
        $table->foreignId('booking_id')->nullable()->constrained()->onDelete('cascade');
        $table->foreignId('customer_id')->nullable()->constrained()->onDelete('cascade');
        
        $table->decimal('amount', 15, 2); // The money amount
        $table->string('type'); // 'credit' (money in) or 'debit' (money out/refund)
        $table->string('payment_method')->default('cash'); // cash, card, online
        $table->string('reference_number')->nullable(); // Receipt number
        $table->text('description')->nullable();
        
        $table->foreignId('processed_by')->constrained('users'); // Who recorded it?
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
