<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingSeeder extends Seeder
{
    /**
     * Create sample bookings so every screen has something to show.
     * Dates are counted from today, so the demo always looks current.
     */
    public function run(): void
    {
        // Find the ids we need (the users and courts were created by the other seeders)
        $ali = DB::table('users')->where('email', 'ali@court.test')->first();
        $players = DB::table('users')
            ->where('role', 'player')
            ->where('email', 'like', '%@example.%')      // the Faker players
            ->get();
        $courts = DB::table('courts')->get();               // Court 1 to Court 6

        $today = now()->toDateString();                     // e.g. 2026-12-06
        $tomorrow = now()->addDay()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        // (a) Ali: confirmed, Court 1, 2 days from today, 8:30 PM (evening price)
        $this->addBooking($ali->id, $courts[0]->id, now()->addDays(2)->toDateString(), '20:30', 15.00, 'confirmed');

        // (b) Ali: a booking he cancelled yesterday
        $this->addBooking($ali->id, $courts[1]->id, $yesterday, '09:30', 10.00, 'cancelled');

        // (c) A Faker player: still "confirmed" but the time has already passed
        //     (yesterday 10:30 PM). The system will turn it into a no-show.
        //     Uses the second Faker player (0 no-shows), so the count goes to 1.
        $this->addBooking($players[1]->id, $courts[2]->id, $yesterday, '22:30', 15.00, 'confirmed');

        // (d) A VIP booking made by the court worker: no user account, name and phone typed in
        DB::table('bookings')->insert([
            'user_id' => null,
            'vip_name' => "Dato' Hamid",
            'vip_phone' => '012-987 6543',
            'court_id' => $courts[2]->id,                    // Court 3
            'booking_date' => $tomorrow,
            'start_time' => '21:30',
            'price' => 15.00,
            'status' => 'confirmed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // (e) More confirmed bookings tomorrow, so the booking grid looks busy.
        //     These times exist on every day, including Friday.
        $this->addBooking($players[0]->id, $courts[0]->id, $tomorrow, '09:30', 10.00, 'confirmed');
        $this->addBooking($players[1]->id, $courts[1]->id, $tomorrow, '10:30', 10.00, 'confirmed');
        $this->addBooking($players[2]->id, $courts[3]->id, $tomorrow, '16:30', 10.00, 'confirmed');
        $this->addBooking($players[0]->id, $courts[4]->id, $tomorrow, '20:30', 15.00, 'confirmed');
        $this->addBooking($players[2]->id, $courts[5]->id, $tomorrow, '21:30', 15.00, 'confirmed');
    }

    /**
     * Small helper so we don't repeat the same insert code for every player booking.
     */
    private function addBooking($userId, $courtId, $date, $startTime, $price, $status)
    {
        DB::table('bookings')->insert([
            'user_id' => $userId,
            'court_id' => $courtId,
            'booking_date' => $date,
            'start_time' => $startTime,
            'price' => $price,
            'status' => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
