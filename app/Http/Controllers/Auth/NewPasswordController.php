<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));

                // Automatically log the user in after password reset
                Auth::login($user);
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            // Redirect based on the user's role
            $user = Auth::user();

            if ($user->role_as == 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role_as == 'vendor') {
                return redirect()->route('vendor.dashboard');
            } else {
                return redirect()->route('customer.dashboard', [
                    'id' => \Illuminate\Support\Facades\Crypt::encryptString($user->id),
                ]);
            }
        }

        return back()->withInput($request->only('email'))
                    ->withErrors(['email' => __($status)]);
    }

}
