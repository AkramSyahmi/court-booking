<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Makes the page fit phone screens (needed for responsive Bootstrap) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Dungun Court Booking</title>

    <!-- Bootstrap 5 CSS from CDN (deck 5.0) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">

    <!-- Navbar: blue like the hall walls. On phones it collapses into the ☰ button -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">🏸 Dungun Court Booking</a>

            <!-- The ☰ button that only shows on small screens -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">

                    {{-- Not logged in: show Login and Register --}}
                    @guest
                        <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="/register">Register</a></li>
                    @endguest

                    {{-- Logged in: the menu depends on the user's role --}}
                    @auth
                        @if (auth()->user()->role == 'admin')
                            {{-- Court worker menu --}}
                            <li class="nav-item"><a class="nav-link" href="/admin/bookings">Bookings</a></li>
                            <li class="nav-item"><a class="nav-link" href="/admin/vip">Reserve for VIP</a></li>
                            <li class="nav-item"><a class="nav-link" href="/admin/courts">Courts</a></li>
                            <li class="nav-item"><a class="nav-link" href="/admin/players">Players</a></li>
                        @else
                            {{-- Player menu --}}
                            <li class="nav-item"><a class="nav-link" href="/book">Book Court</a></li>
                            <li class="nav-item"><a class="nav-link" href="/my-bookings">My Bookings</a></li>
                        @endif

                        {{-- Logout must be a POST form with @csrf (a plain link would be a GET) --}}
                        <li class="nav-item">
                            <form action="/logout" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">
                                    Logout ({{ auth()->user()->name }})
                                </button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-4">

        {{-- Green message after something worked, e.g. "Court added successfully." --}}
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- Red message when something is not allowed, e.g. "This slot has already been booked." --}}
        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Red list of validation errors from $request->validate() --}}
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Each page puts its own content here --}}
        @yield('content')
    </div>

    <!-- Bootstrap JS (needed for the navbar ☰ button and modals) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
