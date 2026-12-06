@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3 text-primary">Login</h1>

                <form action="/login" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        {{-- old('email') puts back what the user typed if login failed --}}
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <p class="mt-3 mb-0 text-center">
                    No account? <a href="/register">Register here</a>
                </p>

                {{-- TEMPORARY quick login for development. REMOVE this whole block before submission. --}}
                {{-- Each button is a small form that sends a demo account's email and password to /login --}}
                @if (app()->environment('local'))
                    <hr>
                    <p class="small text-muted mb-2 text-center">Quick login (development only)</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <form action="/login" method="POST">
                            @csrf
                            <input type="hidden" name="email" value="admin@court.test">
                            <input type="hidden" name="password" value="password">
                            <button type="submit" class="btn btn-outline-primary btn-sm">Admin</button>
                        </form>
                        <form action="/login" method="POST">
                            @csrf
                            <input type="hidden" name="email" value="ali@court.test">
                            <input type="hidden" name="password" value="password">
                            <button type="submit" class="btn btn-outline-primary btn-sm">Player (Ali)</button>
                        </form>
                        <form action="/login" method="POST">
                            @csrf
                            <input type="hidden" name="email" value="banned@court.test">
                            <input type="hidden" name="password" value="password">
                            <button type="submit" class="btn btn-outline-primary btn-sm">Banned Player</button>
                        </form>
                    </div>
                @endif
                {{-- END TEMPORARY quick login --}}
            </div>
        </div>
    </div>
</div>
@endsection
