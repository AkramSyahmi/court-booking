<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Booking extends Model
{
    // Columns that can be filled using Booking::create() and $booking->update()
    protected $fillable = [
        'user_id',
        'vip_name',
        'vip_phone',
        'court_id',
        'booking_date',
        'start_time',
        'price',
        'status',
    ];

    // ------------------------------------------------------------------
    // BOOKING RULES
    // These functions are "static", so we call them without a booking object,
    // e.g. Booking::slotsFor('2026-12-07').
    // They live here, in ONE place, so the web pages and the API always
    // follow exactly the same rules.
    // ------------------------------------------------------------------

    // All 1-hour slots on a normal day (start times).
    // The hall is open 9:30 AM to 11:30 PM.
    // 18:30 and 19:30 are missing on purpose: the hall closes for Maghrib (6:30 - 8:30 PM).
    public static $normalSlots = [
        '09:30', '10:30', '11:30', '12:30', '13:30', '14:30',
        '15:30', '16:30', '17:30',
        '20:30', '21:30', '22:30',
    ];

    // Slots removed on Fridays because of Friday prayers (12:00 - 3:00 PM).
    // 11:30 and 14:30 are removed too, because they overlap the prayer time.
    public static $fridayClosedSlots = ['11:30', '12:30', '13:30', '14:30'];

    // Returns the list of slot start times for a date
    public static function slotsFor($date)
    {
        // Friday: take the normal slots and remove the prayer-time slots
        if (Carbon::parse($date)->isFriday()) {
            return array_values(array_diff(self::$normalSlots, self::$fridayClosedSlots));
        }

        // Any other day: all normal slots
        return self::$normalSlots;
    }

    // Returns the price of one slot on a court: evening price from 6:30 PM, day price before that
    public static function priceFor($court, $startTime)
    {
        // Times are "HH:MM" text, so '20:30' >= '18:30' compares correctly
        if ($startTime >= '18:30') {
            return $court->evening_price;
        }

        return $court->day_price;
    }

    // Returns the check-in deadline: 10 minutes before the slot starts
    // e.g. date 2026-12-07, time 20:30  ->  2026-12-07 20:20
    public static function deadlineFor($date, $startTime)
    {
        return Carbon::parse($date . ' ' . $startTime)->subMinutes(10);
    }

    // Returns true if this court + date + time already has an active booking
    // (cancelled and no-show bookings do not count, so that slot can be booked again)
    public static function isTaken($courtId, $date, $startTime)
    {
        return Booking::where('court_id', $courtId)
            ->where('booking_date', $date)
            ->where('start_time', $startTime)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->exists();
    }

    // Checks if a slot can be booked.
    // Returns an error message if there is a problem, or null if the slot is OK.
    // (The 7-day limit and the ban are checked by the player controllers,
    //  because VIP bookings made by the admin skip those two rules.)
    public static function slotProblem($court, $date, $startTime)
    {
        // 1. The court must exist and not be under maintenance
        if ($court == null || $court->status != 'available') {
            return 'This court is not available.';
        }

        // 2. The time must be a real slot on that day (e.g. no 19:30, no Friday 12:30)
        if (!in_array($startTime, self::slotsFor($date))) {
            return 'This time slot does not exist on that day.';
        }

        // 3. It must be before the check-in deadline (10 minutes before start)
        if (now() >= self::deadlineFor($date, $startTime)) {
            return 'This slot is too late to book.';
        }

        // 4. Nobody else has booked it
        if (self::isTaken($court->id, $date, $startTime)) {
            return 'This slot has already been booked.';
        }

        // No problem found
        return null;
    }

    // Turns late bookings into no-shows and bans players with 3 no-shows.
    // There is no background timer, so this runs at the start of the
    // booking pages (and the API) every time they are opened.
    public static function markNoShows()
    {
        // Player bookings still waiting for check-in, from today or earlier.
        // VIP bookings (user_id is empty) are skipped: VIPs don't need to check in.
        $bookings = Booking::where('status', 'confirmed')
            ->whereNotNull('user_id')
            ->where('booking_date', '<=', now()->toDateString())
            ->get();

        foreach ($bookings as $booking) {
            // Same rule as slotProblem(): at or after the deadline = too late
            if (now() >= self::deadlineFor($booking->booking_date, $booking->start_time)) {

                // The player did not check in, so it becomes a no-show (the slot is free again)
                $booking->status = 'no_show';
                $booking->save();

                // Add 1 to the player's no-show count
                $player = User::find($booking->user_id);
                $player->no_show_count = $player->no_show_count + 1;

                // 3 no-shows: ban from booking for 7 days, and start counting again from 0
                if ($player->no_show_count >= 3) {
                    $player->banned_until = now()->addDays(7);
                    $player->no_show_count = 0;
                }

                $player->save();
            }
        }
    }
}
