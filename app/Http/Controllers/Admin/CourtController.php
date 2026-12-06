<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use Illuminate\Http\Request;

// Courts CRUD for the court worker (admin).
// Create = store(), Read = index(), Update = edit() + update(), Delete = destroy()
class CourtController extends Controller
{
    // READ: show all courts in a table (the Add Court form is a modal on this page)
    public function index()
    {
        // Only admins may manage courts
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $courts = Court::all();

        return view('admin.courts.index', compact('courts'));
    }

    // CREATE: save a new court from the Add Court modal form
    public function store(Request $request)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        // Check the form. If anything is wrong, Laravel goes back with the errors
        $validated = $request->validate([
            'name' => 'required|max:50|unique:courts,name',      // no two courts with the same name
            'day_price' => 'required|numeric|min:0',
            'evening_price' => 'required|numeric|min:0',
            'status' => 'required|in:available,maintenance',     // only these two values are allowed
        ]);

        Court::create($validated);

        return redirect('/admin/courts')->with('success', 'Court added successfully.');
    }

    // UPDATE (step 1): show the edit form, filled with the court's current data
    public function edit($id)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        // findOrFail() shows a 404 page if the id does not exist
        $court = Court::findOrFail($id);

        return view('admin.courts.edit', compact('court'));
    }

    // UPDATE (step 2): save the changes from the edit form
    public function update(Request $request, $id)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $court = Court::findOrFail($id);

        $validated = $request->validate([
            // ',' . $id  means "ignore this court itself" when checking that the name is unique
            'name' => 'required|max:50|unique:courts,name,' . $id,
            'day_price' => 'required|numeric|min:0',
            'evening_price' => 'required|numeric|min:0',
            'status' => 'required|in:available,maintenance',
        ]);

        $court->update($validated);

        return redirect('/admin/courts')->with('success', 'Court updated successfully.');
    }

    // DELETE: remove a court, but only if it has never been booked
    public function destroy($id)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $court = Court::findOrFail($id);

        // A court with bookings cannot be deleted (the bookings would lose their court).
        // Show a friendly message instead of a database error.
        if (Booking::where('court_id', $id)->count() > 0) {
            return redirect('/admin/courts')->with('error', 'This court has bookings. Set it to Maintenance instead.');
        }

        $court->delete();

        return redirect('/admin/courts')->with('success', 'Court deleted successfully.');
    }
}
