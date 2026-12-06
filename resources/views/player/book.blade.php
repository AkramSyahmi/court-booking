@extends('layouts.app')

@section('title', 'Book Court')

@section('content')
    <h1 class="h3 text-primary mb-3">Book a Court</h1>

    {{-- Shown when the ?date= in the address bar was wrong --}}
    @if ($dateError)
        <div class="alert alert-danger">{{ $dateError }}</div>
    @endif

    {{-- Shown when the player is banned --}}
    @if ($isBanned)
        <div class="alert alert-danger">
            Booking suspended until {{ $user->banned_until->format('d M Y') }} because of 3 no-shows.
            Please contact the counter if this is a mistake.
        </div>
    @endif

    {{-- ===== Select Date: 8 boxes, like a cinema booking page ===== --}}
    <h2 class="h6 text-muted">Select Date</h2>
    <div class="d-flex flex-wrap gap-2 mb-4">
        @foreach ($dates as $day)
            {{-- The selected date is yellow (btn-warning), the others are blue outlines --}}
            <a href="/book?date={{ $day->toDateString() }}"
               class="btn {{ $day->toDateString() == $date ? 'btn-warning' : 'btn-outline-primary bg-white' }} text-center lh-sm py-2"
               style="width: 4.5rem;">
                <small class="d-block">{{ strtoupper($day->format('D')) }}</small>
                <span class="d-block fs-4 fw-bold">{{ $day->format('d') }}</span>
                <small class="d-block">{{ $day->format('M') }}</small>
            </a>
        @endforeach
    </div>

    {{-- ===== Select Court & Time ===== --}}
    <h2 class="h6 text-muted">Select Court &amp; Time</h2>

    {{-- Colour legend --}}
    <div class="mb-3 small">
        <span class="badge border border-primary text-primary bg-white me-2">Available</span>
        <span class="badge bg-secondary me-2">Booked / Unavailable</span>
        <span class="badge bg-success">Your booking</span>
    </div>

    {{-- One card per court --}}
    @foreach ($courts as $court)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h3 class="h5 mb-1 text-primary">{{ $court->name }}</h3>
                <p class="small text-muted mb-2">
                    Day RM {{ $court->day_price }} / hour &middot; Evening (from 6:30 PM) RM {{ $court->evening_price }} / hour
                </p>

                {{-- The time boxes. flex-wrap lets them move to the next line on small screens --}}
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($slots as $slot)
                        @php $box = $grid[$court->id][$slot]; @endphp

                        @if ($box['status'] == 'available')
                            {{-- Available: clicking opens the confirm modal below --}}
                            <button type="button" class="btn btn-outline-primary bg-white text-center lh-sm" style="width: 7rem;"
                                    data-bs-toggle="modal" data-bs-target="#{{ $box['modalId'] }}">
                                <span class="d-block fw-bold">{{ $box['label'] }}</span>
                                <small>AVAILABLE</small>
                            </button>
                        @elseif ($box['status'] == 'mine')
                            <button type="button" class="btn btn-success text-center lh-sm" style="width: 7rem;" disabled>
                                <span class="d-block fw-bold">{{ $box['label'] }}</span>
                                <small>YOUR BOOKING</small>
                            </button>
                        @elseif ($box['status'] == 'booked')
                            <button type="button" class="btn btn-secondary text-center lh-sm" style="width: 7rem;" disabled>
                                <span class="d-block fw-bold">{{ $box['label'] }}</span>
                                <small>BOOKED</small>
                            </button>
                        @else
                            <button type="button" class="btn btn-secondary text-center lh-sm" style="width: 7rem;" disabled>
                                <span class="d-block fw-bold">{{ $box['label'] }}</span>
                                <small>UNAVAILABLE</small>
                            </button>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Confirm modals: one for each available slot of this court --}}
        @foreach ($slots as $slot)
            @php $box = $grid[$court->id][$slot]; @endphp
            @if ($box['status'] == 'available')
                <div class="modal fade" id="{{ $box['modalId'] }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Confirm Booking</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <form action="/bookings" method="POST">
                                @csrf
                                {{-- Hidden fields tell the server which slot was chosen --}}
                                <input type="hidden" name="court_id" value="{{ $court->id }}">
                                <input type="hidden" name="booking_date" value="{{ $date }}">
                                <input type="hidden" name="start_time" value="{{ $slot }}">

                                <div class="modal-body">
                                    <p class="mb-1"><strong>Court:</strong> {{ $court->name }}</p>
                                    <p class="mb-1"><strong>Date:</strong> {{ date('D, d M Y', strtotime($date)) }}</p>
                                    <p class="mb-1"><strong>Time:</strong> {{ $box['label'] }} (1 hour)</p>
                                    <p class="mb-3"><strong>Price:</strong> RM {{ $box['price'] }} (pay at the counter)</p>
                                    <div class="alert alert-warning mb-0 small">
                                        Check in at the counter by <strong>{{ $box['deadline'] }}</strong>,
                                        or the booking will be cancelled automatically.
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Confirm Booking</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endforeach
@endsection
