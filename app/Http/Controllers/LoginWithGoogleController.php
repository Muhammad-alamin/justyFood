<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;

class LoginWithGoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            // Check if user exists by Google ID
            $finduser = User::where('google_id', $user->id)->first();

            if ($finduser) {
                // If user with Google ID exists, log them in
                Auth::login($finduser);
                return redirect()->intended('/'); // Redirect to the desired page after login
            } else {
                // Check if a user exists with the same email
                $finduserByEmail = User::where('email', $user->email)->first();

                if ($finduserByEmail) {
                    // If email already exists, update Google ID and log in
                    $finduserByEmail->update([
                        'google_id' => $user->id,
                    ]);
                    Auth::login($finduserByEmail);
                } else {
                    // Create a new user
                    $newUser = User::create([
                        'name' => $user->name,
                        'email' => $user->email,
                        'google_id' => $user->id,
                        'password' => encrypt('123456dummy'), // Dummy password for non-local login
                    ]);
                    Auth::login($newUser);
                }
            }

            return redirect()->intended('/'); // Redirect to the desired page after login
        } catch (Exception $e) {
            // Log or display error for debugging
            return redirect('/login')->withErrors(['error' => $e->getMessage()]);
        }
    }
}
