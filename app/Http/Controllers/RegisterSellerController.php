<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\Registered;

use App\Mail\SellerWelcomeMail;
use Illuminate\Support\Facades\Mail;

class RegisterSellerController extends Controller
{
    public function index()
    {
        return view('RegisterSeller');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:20',
            'email' => 'required|unique:users',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[A-Z]/',       // Must contain at least one uppercase letter
                'regex:/[a-z]/',       // Must contain at least one lowercase letter
                'regex:/[0-9]/',       // Must contain at least one number
                'regex:/[@$!%*?&#]/',  // Must contain a special character
            ],
        ]);

        // Create a new user
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->country = $request->country;
        $user->role_as = 'vendor';
        $user->status = 'Active';
        $user->password = Hash::make($request->password);
        $user->save();

        // Log the user in
        Auth::login($user);
        
        // Send welcome email to seller
        Mail::to($user->email)->send(new SellerWelcomeMail($user));

        return redirect()->route('vendor.dashboard');
    }

}
