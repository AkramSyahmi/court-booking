<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourtSeeder extends Seeder
{
    /**
     * Create the 6 badminton courts in the hall.
     */
    public function run(): void
    {
        // Loop from 1 to 6, one row for each court
        for ($number = 1; $number <= 6; $number++) {
            DB::table('courts')->insert([
                'name' => 'Court ' . $number,     // "Court 1", "Court 2", ...
                'day_price' => 10.00,              // RM 10 per hour (before 6:30 PM)
                'evening_price' => 15.00,          // RM 15 per hour (from 6:30 PM)
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
