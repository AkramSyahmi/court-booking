{{-- TEMPORARY page shown until the real page is built (Book Court in Task 8, Bookings in Task 10) --}}
@extends('layouts.app')

@section('title', 'Coming Soon')

@section('content')
    <h1 class="h4">Logged in as {{ auth()->user()->name }} ({{ auth()->user()->role }})</h1>
    <p class="text-muted">This page will be built in a later task.</p>
@endsection
