<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

// Player pages: Book Court (the cinema-style grid) and saving a booking
class BookingController extends Controller
{
    // Show the Book Court page for one date
    public function index(Request $request)
    {
        // Only players book courts. Admins are sent to their own Bookings page.
        if (auth()->user()->role != 'player') {
            return redirect('/admin/bookings');
        }

        // First, turn any late bookings into no-shows (and ban players with 3)
        Booking::markNoShows();

        $today = now()->toDateString();               // e.g. 2026-12-06
        $lastDay = now()->addDays(7)->toDateString();  // players can book up to 7 days ahead

        // Read the date from the address bar (?date=2026-12-07). No date = today.
        $date = $request->input('date', $today);
        $dateError = null;

        // If the date is not a real date, or outside today..today+7, show today instead
        if (strtotime($date) === false) {
            $date = $today;
            $dateError = 'Please choose a date within the next 7 days.';
        } else {
            $date = Carbon::parse($date)->toDateString();   // tidy the format to YYYY-MM-DD
            if ($date < $today || $date > $lastDay) {
                $date = $today;
                $dateError = 'Please choose a date within the next 7 days.';
            }
        }

        // The 8 date boxes at the top: today and the next 7 days
        $dates = [];
        for ($i = 0; $i <= 7; $i++) {
            $dates[] = now()->addDays($i);
        }

        // Courts players can see (courts under maintenance are hidden)
        $courts = Court::where('status', 'available')->get();

        // Slot times for this date (Friday has fewer slots)
        $slots = Booking::slotsFor($date);

        // Active bookings on this date, so we know which slots are taken
        $bookings = Booking::where('booking_date', $date)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->get();

        // Remember who booked each slot, using a key like "3-20:30" (court id - time)
        $bookedBy = [];
        foreach ($bookings as $booking) {
            $key = $booking->court_id . '-' . $booking->start_time;
            $bookedBy[$key] = $booking->user_id;   // empty (null) for a VIP booking
        }

        // Is this player banned right now?
        $user = auth()->user();
        $isBanned = $user->banned_until != null && $user->banned_until > now();

        // Work out every box on the grid here, so the view only has to display it.
        // $grid[court id][time] = status, label, price, deadline, modal id
        $grid = [];
        foreach ($courts as $court) {
            foreach ($slots as $slot) {
                $key = $court->id . '-' . $slot;
                $deadline = Booking::deadlineFor($date, $slot);

                if (array_key_exists($key, $bookedBy) && $bookedBy[$key] == $user->id) {
                    $status = 'mine';           // this player's own booking
                } elseif (array_key_exists($key, $bookedBy)) {
                    $status = 'booked';         // someone else (or a VIP) booked it
                } elseif (now() >= $deadline || $isBanned) {
                    $status = 'unavailable';    // too late to book, or the player is banned
                } else {
                    $status = 'available';
                }

                $grid[$court->id][$slot] = [
                    'status' => $status,
                    'label' => date('g:i A', strtotime($slot)),        // "20:30" -> "8:30 PM"
                    'price' => Booking::priceFor($court, $slot),
                    'deadline' => $deadline->format('g:i A'),
                    'modalId' => 'book-' . $court->id . '-' . str_replace(':', '', $slot),   // e.g. book-3-2030
                ];
            }
        }

        return view('player.book', compact('date', 'dateError', 'dates', 'courts', 'slots', 'grid', 'isBanned', 'user'));
    }

    // Save a new booking from the confirm modal
    public function store(Request $request)
    {
        if (auth()->user()->role != 'player') {
            return redirect('/admin/bookings');
        }

        // Make sure the ban information is up to date before checking it
        Booking::markNoShows();

        $lastDay = now()->addDays(7)->toDateString();

        // The form sends hidden fields. Someone could change them, so check everything again.
        $request->validate([
            'court_id' => 'required|integer',
            'booking_date' => 'required|date|after_or_equal:today|before_or_equal:' . $lastDay,
            'start_time' => 'required',
        ]);

        // Banned players cannot book
        $user = auth()->user();
        if ($user->banned_until != null && $user->banned_until > now()) {
            return back()->with('error', 'Booking suspended until ' . $user->banned_until->format('d M Y') . ' because of 3 no-shows.');
        }

        // Check the court, the time, the deadline and double booking (shared rules in the Booking model)
        $court = Court::find($request->court_id);
        $problem = Booking::slotProblem($court, $request->booking_date, $request->start_time);
        if ($problem != null) {
            return back()->with('error', $problem);
        }

        // Everything is OK: save the booking. It is confirmed straight away.
        Booking::create([
            'user_id' => $user->id,
            'court_id' => $court->id,
            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'price' => Booking::priceFor($court, $request->start_time),
            'status' => 'confirmed',
        ]);

        $niceDate = date('D, d M Y', strtotime($request->booking_date));
        $niceTime = date('g:i A', strtotime($request->start_time));
        $deadline = Booking::deadlineFor($request->booking_date, $request->start_time)->format('g:i A');

        return redirect('/book?date=' . $request->booking_date)
            ->with('success', 'Booking confirmed: ' . $court->name . ', ' . $niceDate . ', ' . $niceTime . '. Check in at the counter by ' . $deadline . '.');
    }

    // Show the logged-in player's own bookings, newest first
    public function myBookings()
    {
        if (auth()->user()->role != 'player') {
            return redirect('/admin/bookings');
        }

        // Update late bookings first, so the statuses shown are correct
        Booking::markNoShows();

        // Join bookings with courts to get the court name (join, deck 7.0)
        $bookings = DB::table('bookings')
            ->join('courts', 'courts.id', '=', 'bookings.court_id')
            ->select('bookings.*', 'courts.name as court_name')
            ->where('bookings.user_id', auth()->user()->id)
            ->orderBy('bookings.booking_date', 'desc')
            ->orderBy('bookings.start_time', 'desc')
            ->get();

        // Decide for each booking if the Cancel button should show:
        // only "confirmed" bookings, and only before the check-in deadline
        foreach ($bookings as $booking) {
            $deadline = Booking::deadlineFor($booking->booking_date, $booking->start_time);
            $booking->can_cancel = ($booking->status == 'confirmed' && now() < $deadline);
        }

        $user = auth()->user();

        return view('player.my-bookings', compact('bookings', 'user'));
    }

    // The player cancels one of their own bookings
    public function cancel($id)
    {
        if (auth()->user()->role != 'player') {
            return redirect('/admin/bookings');
        }

        $booking = Booking::findOrFail($id);

        // A player may only cancel their OWN booking
        if ($booking->user_id != auth()->user()->id) {
            abort(403);
        }

        // Only confirmed bookings, and only before the check-in deadline
        $deadline = Booking::deadlineFor($booking->booking_date, $booking->start_time);
        if ($booking->status != 'confirmed' || now() >= $deadline) {
            return redirect('/my-bookings')->with('error', 'This booking can no longer be cancelled.');
        }

        // Cancelling frees the slot and does NOT count as a no-show
        $booking->status = 'cancelled';
        $booking->save();

        return redirect('/my-bookings')->with('success', 'Booking cancelled.');
    }
}
