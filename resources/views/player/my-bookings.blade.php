@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
    <h1 class="h3 text-primary mb-3">My Bookings</h1>

    {{-- Warn the player when they are close to a ban (1 or 2 no-shows) --}}
    @if ($user->no_show_count == 1 || $user->no_show_count == 2)
        <div class="alert alert-warning">
            You have {{ $user->no_show_count }} of 3 no-shows. At 3, booking is suspended for 7 days.
        </div>
    @endif

    @if (count($bookings) == 0)
        <p class="text-muted">You have no bookings yet. <a href="/book">Book a court</a>.</p>
    @else
        {{-- table-responsive lets the table scroll sideways on small phones --}}
        <div class="table-responsive">
            <table class="table table-striped align-middle bg-white">
                <thead class="table-primary">
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Court</th>
                        <th>Price (RM)</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td class="text-nowrap">{{ date('D, d M Y', strtotime($booking->booking_date)) }}</td>
                            <td class="text-nowrap">{{ date('g:i A', strtotime($booking->start_time)) }}</td>
                            <td>{{ $booking->court_name }}</td>
                            <td>{{ $booking->price }}</td>
                            <td>
                                {{-- A different badge colour for each status --}}
                                @if ($booking->status == 'confirmed')
                                    <span class="badge bg-primary">Confirmed</span>
                                @elseif ($booking->status == 'checked_in')
                                    <span class="badge bg-success">Checked in</span>
                                @elseif ($booking->status == 'cancelled')
                                    <span class="badge bg-secondary">Cancelled</span>
                                @else
                                    <span class="badge bg-danger">No-show</span>
                                @endif
                            </td>
                            <td>
                                @if ($booking->can_cancel)
                                    <form action="/bookings/{{ $booking->id }}/cancel" method="POST"
                                        onsubmit="return confirm('Cancel this booking?')">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Cancel</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
