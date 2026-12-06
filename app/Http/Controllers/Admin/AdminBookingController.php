<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

// Counter view for the court worker: see a day's bookings, check players in, cancel bookings
class AdminBookingController extends Controller
{
    // Show all bookings for one date (default: today)
    public function index(Request $request)
    {
        // Only admins may use this page
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        // Turn late bookings into no-shows first, so the statuses are correct
        Booking::markNoShows();

        // Read ?date= from the address bar. Admins are not limited to 7 days.
        $today = now()->toDateString();
        $date = $request->input('date', $today);
        $dateError = null;

        if (strtotime($date) === false) {
            $date = $today;
            $dateError = 'That date is not valid. Showing today instead.';
        } else {
            $date = Carbon::parse($date)->toDateString();
        }

        // bookings JOIN courts (every booking has a court)
        // bookings LEFT JOIN users (a VIP booking has no user, but must still be listed)
        $bookings = DB::table('bookings')
            ->join('courts', 'courts.id', '=', 'bookings.court_id')
            ->leftJoin('users', 'users.id', '=', 'bookings.user_id')
            ->select(
                'bookings.*',
                'courts.name as court_name',
                'users.name as player_name',
                'users.phone as player_phone'
            )
            ->where('bookings.booking_date', $date)
            ->orderBy('bookings.start_time')
            ->orderBy('courts.id')
            ->get();

        // Decide which buttons each row gets
        foreach ($bookings as $booking) {
            $deadline = Booking::deadlineFor($booking->booking_date, $booking->start_time);

            // Check in: player bookings only (not VIP), still confirmed, before the deadline
            $booking->can_check_in = ($booking->user_id != null && $booking->status == 'confirmed' && now() < $deadline);

            // Cancel: any confirmed booking (player or VIP)
            $booking->can_cancel = ($booking->status == 'confirmed');
        }

        return view('admin.bookings', compact('bookings', 'date', 'dateError'));
    }

    // The player has arrived at the counter: mark the booking as checked in
    public function checkIn($id)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $booking = Booking::findOrFail($id);
        $deadline = Booking::deadlineFor($booking->booking_date, $booking->start_time);

        // Only a confirmed player booking, before the 10-minute deadline
        if ($booking->user_id == null || $booking->status != 'confirmed' || now() >= $deadline) {
            return redirect('/admin/bookings?date=' . $booking->booking_date)
                ->with('error', 'This booking can no longer be checked in.');
        }

        $booking->status = 'checked_in';
        $booking->save();

        // Build a friendly message, e.g. "Ali Ahmad checked in for Court 2, 3:30 PM."
        $player = User::find($booking->user_id);
        $court = Court::find($booking->court_id);
        $time = date('g:i A', strtotime($booking->start_time));

        return redirect('/admin/bookings?date=' . $booking->booking_date)
            ->with('success', $player->name . ' checked in for ' . $court->name . ', ' . $time . '.');
    }

    // The court worker cancels a booking (player or VIP), which frees the slot
    public function cancel($id)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $booking = Booking::findOrFail($id);

        if ($booking->status != 'confirmed') {
            return redirect('/admin/bookings?date=' . $booking->booking_date)
                ->with('error', 'Only confirmed bookings can be cancelled.');
        }

        $booking->status = 'cancelled';
        $booking->save();

        return redirect('/admin/bookings?date=' . $booking->booking_date)
            ->with('success', 'Booking cancelled.');
    }
}
