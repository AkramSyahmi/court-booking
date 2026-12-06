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
        // The courts table stores the 6 badminton courts in the hall
        Schema::create('courts', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();                    // e.g. "Court 1", no two courts with the same name
            $table->decimal('day_price', 6, 2);                  // price per hour before 6:30 PM (RM 10.00)
            $table->decimal('evening_price', 6, 2);              // price per hour from 6:30 PM (RM 15.00)
            $table->string('status')->default('available');      // 'available' or 'maintenance'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courts');
    }
};
