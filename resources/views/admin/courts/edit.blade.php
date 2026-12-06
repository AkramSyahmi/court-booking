@extends('layouts.app')

@section('title', 'Edit Court')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <h1 class="h3 text-primary mb-3">Edit {{ $court->name }}</h1>

        <div class="card shadow-sm">
            <div class="card-body">
                {{-- HTML forms only support GET and POST, so @method('PUT') tells Laravel this is an update --}}
                <form action="/admin/courts/{{ $court->id }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- old('name', $court->name): show what the user typed if validation failed, otherwise the saved value --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Court Name</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $court->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="day_price" class="form-label">Day Price (RM per hour)</label>
                        <input type="number" step="0.01" min="0" name="day_price" id="day_price" class="form-control @error('day_price') is-invalid @enderror" value="{{ old('day_price', $court->day_price) }}" required>
                        @error('day_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="evening_price" class="form-label">Evening Price (RM per hour, from 6:30 PM)</label>
                        <input type="number" step="0.01" min="0" name="evening_price" id="evening_price" class="form-control @error('evening_price') is-invalid @enderror" value="{{ old('evening_price', $court->evening_price) }}" required>
                        @error('evening_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        {{-- @selected() picks the option that matches the court's current status (lab 9.1) --}}
                        <select name="status" id="status" class="form-select" required>
                            <option value="available" @selected(old('status', $court->status) == 'available')>Available</option>
                            <option value="maintenance" @selected(old('status', $court->status) == 'maintenance')>Maintenance</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="/admin/courts" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
