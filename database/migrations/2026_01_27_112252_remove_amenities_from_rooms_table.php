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
    Schema::table('rooms', function (Blueprint $table) {
        $table->dropColumn('amenities'); // This deletes the old string column
    });
}

public function down()
{
    Schema::table('rooms', function (Blueprint $table) {
        $table->string('amenities')->nullable(); // This adds it back if you rollback
    });
}
};
