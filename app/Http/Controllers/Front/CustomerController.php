<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Mail\UserRegistered;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;


class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('front.customerRegistration.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */


     public function store(Request $request)
     {
         $request->validate([
             'username' => 'required|max:20',
             'email' => 'required|unique:users|email',
             'password' => [
                 'required',
                 'confirmed',
                 'min:8',
                 'regex:/[A-Z]/',
                 'regex:/[a-z]/',
                 'regex:/[0-9]/',
                 'regex:/[@$!%*?&#]/',
             ],
         ]);

         // Create new user
         $user = new User();
         $user->name = $request->username;
         $user->email = $request->email;
         $user->password = Hash::make($request->password);
         $user->status = 'Active';
         $user->save();

          // Log the user in
        Auth::login($user);
         // Send registration email
         Mail::to($user->email)->send(new UserRegistered($user));

         // Redirect to the user's dashboard
         return redirect()->route('customer.dashboard', [
                'id' => \Illuminate\Support\Facades\Crypt::encryptString(\Illuminate\Support\Facades\Auth::user()->id)
            ]);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $cus_id = decrypt($id);
        $data['userId'] = User::where('id', $cus_id)->first();
        return view('front.customerInformation.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (auth()->user()->demo_id == 1) {
            Toastr::error('Demo account are not change anything!', 'error', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        } else {
            $d_id = decrypt($id);
            $request->validate([
                'username' => 'required|max:20',
                'email' => 'required|unique:users,email,' . $d_id,
                'mobile' => 'required|unique:users,mobile,' . $d_id,
            ]);

            $data = User::find($d_id);
            $data->name = $request->username;
            $data->mobile = $request->mobile;
            $data->email = $request->email;

            $db_pass = auth()->user()->password;
            $old_pass = $request->cur_password;
            $new_pass = $request->new_password;
            $confirm_pass = $request->conf_password;
            if (Hash::check($old_pass, $db_pass)) {
                if ($new_pass == $confirm_pass) {
                    $data->update([
                        'password' => Hash::make($request->new_password)
                    ]);
                    auth()->logout();
                    return redirect()->route('login');
                } else {
                    Toastr::error('Neues Passwort und Bestätigungspasswort stimmen nicht überein.', 'error', ["positionClass" => "toast-top-right"]);
                    return redirect()->back();
                }

            } else {
                Toastr::error('Altes Passwort stimmt nicht überein.', 'error', ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }
            $data->save();
            Toastr::success('Informationen erfolgreich aktualisiert', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
