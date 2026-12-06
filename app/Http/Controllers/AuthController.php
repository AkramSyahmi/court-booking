<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Home page "/": send the user to the right place
    public function home()
    {
        // Logged in? Go to the page for their role
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        // Not logged in: go to the login page
        return redirect('/login');
    }

    // Show the login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Check the email and password, then log the user in
    public function login(Request $request)
    {
        // Both fields must be filled in
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Auth::attempt() finds the user by email and compares the password with the hashed one
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // Make a new session id after login (stops session fixation attacks)
            $request->session()->regenerate();

            return $this->redirectByRole();
        }

        // Wrong email or password: go back with a red message and keep the email typed in
        return back()
            ->with('error', 'The email or password is incorrect.')
            ->withInput($request->only('email'));
    }

    // Show the register form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Create a new player account
    public function register(Request $request)
    {
        // Check every field. If something is wrong, Laravel goes back to the form with the errors
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',   // no two accounts with the same email
            'phone' => 'required|max:20',
            'password' => 'required|min:8|confirmed',         // 'confirmed' = must match password_confirmation
        ]);

        // Save the new user. Registering always creates a player (admins come from the seeder)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),    // store the password as a hash
            'role' => 'player',
        ]);

        // Log the new player in straight away
        Auth::login($user);

        return redirect('/book')->with('success', 'Welcome, ' . $user->name . '! Your account has been created.');
    }

    // Log out and go back to the login page
    public function logout(Request $request)
    {
        Auth::logout();

        // Clear the old session and make a new CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have logged out.');
    }

    // Admins go to the counter bookings page, players go to the Book Court page
    private function redirectByRole()
    {
        if (Auth::user()->role == 'admin') {
            return redirect('/admin/bookings');
        }

        return redirect('/book');
    }
}
