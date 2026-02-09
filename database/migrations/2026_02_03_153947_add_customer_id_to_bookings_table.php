<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('bookings', function (Blueprint $table) {
        // 1. Add the new ID column if it's not there
        if (!Schema::hasColumn('bookings', 'customer_id')) {
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('cascade');
        }

        // 2. Make the OLD columns optional so they don't block the save
        $table->string('customer_name')->nullable()->change();
        $table->string('customer_email')->nullable()->change();
    });
}

};
