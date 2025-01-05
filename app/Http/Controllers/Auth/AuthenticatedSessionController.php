<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Redirect;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        Redirect::setIntendedUrl(url()->previous());
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
    {
        $remember = $request->has('remember'); // Check if "Remember Me" is checked

        $request->authenticate($remember);

        // Store email and password in cookies if "Remember Me" is checked
        if ($remember) {
            Cookie::queue('remember_email', $request->email, 60); // 60 minutes
            Cookie::queue('remember_password', encrypt($request->password), 60); // Encrypted password
        } else {
            // Clear cookies if "Remember Me" is not checked
            Cookie::queue(Cookie::forget('remember_email'));
            Cookie::queue(Cookie::forget('remember_password'));
        }

        $request->session()->regenerate();

        if (Auth::user()->role_as == 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::user()->role_as == 'vendor') {
            return redirect()->route('vendor.dashboard');
        } else {
            return redirect()->route('home');
        }
    }


    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // // Clear cookies on logout
        // Cookie::queue(Cookie::forget('remember_email'));
        // Cookie::queue(Cookie::forget('remember_password'));

        return redirect('/');
    }
}
