@extends('layouts.app')

@section('title', 'Courts')

@section('content')
    {{-- Title on the left, Add button on the right (same layout as lab 9.1) --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 text-primary mb-0">Courts</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourtModal">
            + Add Court
        </button>
    </div>

    {{-- table-responsive lets the table scroll sideways on small phones --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle bg-white">
            <thead class="table-primary">
                <tr>
                    <th>Name</th>
                    <th>Day Price (RM)</th>
                    <th>Evening Price (RM)</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($courts as $court)
                    <tr>
                        <td>{{ $court->name }}</td>
                        <td>{{ $court->day_price }}</td>
                        <td>{{ $court->evening_price }}</td>
                        <td>
                            {{-- Green badge for available, yellow for maintenance --}}
                            @if ($court->status == 'available')
                                <span class="badge bg-success">Available</span>
                            @else
                                <span class="badge bg-warning text-dark">Maintenance</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <a href="/admin/courts/{{ $court->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                            {{-- Delete is a POST form (with @method('DELETE')) so it is protected by the CSRF token --}}
                            <form action="/admin/courts/{{ $court->id }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Delete {{ $court->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Add Court modal (kept outside the table, like lab 9.1) --}}
    <div class="modal fade" id="addCourtModal" tabindex="-1" aria-labelledby="addCourtModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCourtModalLabel">Add Court</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="/admin/courts" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Court Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Court 7" required>
                        </div>
                        <div class="mb-3">
                            <label for="day_price" class="form-label">Day Price (RM per hour)</label>
                            <input type="number" step="0.01" min="0" name="day_price" id="day_price" class="form-control" value="{{ old('day_price', '10.00') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="evening_price" class="form-label">Evening Price (RM per hour, from 6:30 PM)</label>
                            <input type="number" step="0.01" min="0" name="evening_price" id="evening_price" class="form-control" value="{{ old('evening_price', '15.00') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="available" @selected(old('status') == 'available')>Available</option>
                                <option value="maintenance" @selected(old('status') == 'maintenance')>Maintenance</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Court</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
