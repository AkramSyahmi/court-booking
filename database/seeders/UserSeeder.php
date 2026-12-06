<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Create the admin account, two fixed demo players and three random players.
     * Every account uses the password "password".
     */
    public function run(): void
    {
        // 1. The court worker (admin) account
        DB::table('users')->insert([
            'name' => 'Court Admin',
            'email' => 'admin@court.test',
            'phone' => '09-842 3860',
            'password' => Hash::make('password'),   // never store a plain password
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. A normal player used for the demo
        DB::table('users')->insert([
            'name' => 'Ali Ahmad',
            'email' => 'ali@court.test',
            'phone' => '012-345 6789',
            'password' => Hash::make('password'),
            'role' => 'player',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. A player who is already banned for 5 more days (to demo the ban message)
        DB::table('users')->insert([
            'name' => 'Banned Player',
            'email' => 'banned@court.test',
            'phone' => '013-111 2222',
            'password' => Hash::make('password'),
            'role' => 'player',
            'banned_until' => now()->addDays(5),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Three random players made with Faker
        // 'ms_MY' gives Malaysian names and phone numbers
        $faker = Faker::create('ms_MY');

        foreach (range(1, 3) as $number) {
            // The first random player already has 2 no-shows (to demo the warning message)
            if ($number == 1) {
                $noShows = 2;
            } else {
                $noShows = 0;
            }

            DB::table('users')->insert([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'phone' => $faker->mobileNumber(),
                'password' => Hash::make('password'),
                'role' => 'player',
                'no_show_count' => $noShows,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
