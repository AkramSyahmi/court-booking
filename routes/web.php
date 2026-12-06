<?php

use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\CourtController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// Home page: sends the user to login, or to their own page if already logged in
Route::get('/', [AuthController::class, 'home']);

// Pages for people who are NOT logged in (guest middleware)
Route::middleware(['guest'])->group(function () {
    // ->name('login') is needed: Laravel sends guests to the route named 'login'
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Pages for people who ARE logged in (auth middleware, deck 4.1)
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // ----- Player pages -----
    Route::get('/book', [BookingController::class, 'index']);          // Book Court grid
    Route::post('/bookings', [BookingController::class, 'store']);     // save a booking
    Route::get('/my-bookings', [BookingController::class, 'myBookings']);              // player's own bookings
    Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel']);        // player cancels a booking

    // ----- Admin pages -----

    // Counter view: a day's bookings, check in, cancel
    Route::get('/admin/bookings', [AdminBookingController::class, 'index']);
    Route::post('/admin/bookings/{id}/checkin', [AdminBookingController::class, 'checkIn']);
    Route::post('/admin/bookings/{id}/cancel', [AdminBookingController::class, 'cancel']);

    // Courts CRUD: Route::resource makes the index, store, edit, update and destroy routes (deck 4.1).
    // 'create' and 'show' are not needed: the Add form is a modal on the index page.
    Route::resource('admin/courts', CourtController::class)->except(['create', 'show']);
});
