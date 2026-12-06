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
        // The bookings table links a player (or a VIP) to a court, date and time
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Who booked: links to users.id
            // nullable() because a VIP booking made by the court worker has no user account
            $table->foreignId('user_id')->nullable()->constrained();

            // Only filled for VIP bookings (the worker types the VIP's name and phone)
            $table->string('vip_name')->nullable();
            $table->string('vip_phone')->nullable();

            // Which court: links to courts.id
            // A court that has bookings cannot be deleted (the foreign key blocks it)
            $table->foreignId('court_id')->constrained();

            $table->date('booking_date');                        // e.g. 2026-12-07
            $table->string('start_time', 5);                     // e.g. "20:30" (every slot is 1 hour long)
            $table->decimal('price', 6, 2);                      // price charged when the booking was made
            $table->string('status')->default('confirmed');      // confirmed, checked_in, cancelled or no_show
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
