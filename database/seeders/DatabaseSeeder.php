<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Run with: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        // Order matters: bookings need the users and courts to exist first
        $this->call([
            CourtSeeder::class,
            UserSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
