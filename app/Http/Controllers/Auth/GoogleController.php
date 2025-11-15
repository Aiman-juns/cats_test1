<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request; // This line is important
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google.
     */
    public function callback()
    {
        try {
            // Get the user from Google
            $googleUser = Socialite::driver('google')->user();

            // Find a user in your database with this email,
            // or create a new one if they don't exist
            $user = User::updateOrCreate(
                ['email' => $googleUser->getEmail()], // Find by email
                [
                    'name' => $googleUser->getName(), // Update/set name
                    'google_id' => $googleUser->getId(), // Save their Google ID
                    'password' => Hash::make(str()->random(24)) // Set a random password
                ]
            );

            // Log the user in
            Auth::login($user, true);

            session()->regenerate();

            // --- This is our RBAC Redirection ---
            if ($user->role === 'admin') {
                // If they are an admin, send to admin dashboard
                return redirect()->route('admin.dashboard');
            } else {
                // If they are a normal user, send to user dashboard
                return redirect()->route('dashboard');
            }

        } catch (\Exception $e) {
            // If something goes wrong, send back to login with an error
            return redirect()->route('login')->withErrors(['email' => 'Unable to login using Google.']);
        }
    }
}