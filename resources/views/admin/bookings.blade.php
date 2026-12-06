@extends('layouts.app')

@section('title', 'Bookings')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 text-primary mb-0">Bookings for {{ date('D, d M Y', strtotime($date)) }}</h1>
        <a href="/admin/vip" class="btn btn-warning">Reserve for VIP</a>
    </div>

    @if ($dateError)
        <div class="alert alert-danger">{{ $dateError }}</div>
    @endif

    {{-- Pick a date. method="GET" puts it in the address bar as ?date=... --}}
    <form action="/admin/bookings" method="GET" class="d-flex gap-2 mb-3" style="max-width: 22rem;">
        <input type="date" name="date" class="form-control" value="{{ $date }}">
        <button type="submit" class="btn btn-primary">Show</button>
    </form>

    @if (count($bookings) == 0)
        <p class="text-muted">No bookings on this date.</p>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle bg-white">
                <thead class="table-primary">
                    <tr>
                        <th>Time</th>
                        <th>Court</th>
                        <th>Booked by</th>
                        <th>Phone</th>
                        <th>Price (RM)</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td class="text-nowrap">{{ date('g:i A', strtotime($booking->start_time)) }}</td>
                            <td>{{ $booking->court_name }}</td>

                            {{-- VIP bookings have no user, so show the typed VIP name and phone instead --}}
                            @if ($booking->user_id == null)
                                <td>{{ $booking->vip_name }} <span class="badge bg-warning text-dark">VIP</span></td>
                                <td class="text-nowrap">{{ $booking->vip_phone }}</td>
                            @else
                                <td>{{ $booking->player_name }}</td>
                                <td class="text-nowrap">{{ $booking->player_phone }}</td>
                            @endif

                            <td>{{ $booking->price }}</td>
                            <td>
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
                            <td class="text-nowrap">
                                @if ($booking->can_check_in)
                                    <form action="/admin/bookings/{{ $booking->id }}/checkin" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Check in</button>
                                    </form>
                                @endif

                                @if ($booking->can_cancel)
                                    <form action="/admin/bookings/{{ $booking->id }}/cancel" method="POST" class="d-inline"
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
