<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function toggleTheme(Request $request)
    {
        $request->validate([
             'current_theme' => 'required|in:dark,light',
        ]);

        $currentTheme = $request->input('current_theme');
        $newTheme = ($currentTheme === 'dark') ? 'light' : 'dark';

        Session::put('theme', $newTheme);

        return response()->json(['new_theme' => $newTheme]);
    }
    public function index()
    {
        // Order Status Pie Chart
        $orderStatusResult = DB::table('orders')
            ->select(DB::raw('count(*) as total_orders, status'))
            ->where('vendor_id', auth()->user()->id)
            ->groupBy('status')
            ->get();

        $pieChartLabels = [];
        $pieChartData = [];

        foreach ($orderStatusResult as $list) {
            $pieChartLabels[] = $list->status;
            $pieChartData[] = $list->total_orders;
        }
        $arr['pieChartLabels'] = json_encode($pieChartLabels);
        $arr['pieChartData'] = json_encode($pieChartData);

        //monthly report
        $m_o_result = DB::table('orders')
            ->select(DB::raw('count(*) as total_monthly_orders, order_month'))
            ->where('vendor_id', auth()->user()->id)
            ->groupBy('order_month')
            ->get();

        $monthlyCategories = [];
        $monthlyData = [];

        foreach ($m_o_result as $list) {
            $monthlyCategories[] = $list->order_month;
            $monthlyData[] = $list->total_monthly_orders;
        }

        $arr['monthly_categories'] = json_encode($monthlyCategories);
        $arr['monthly_orders'] = json_encode($monthlyData);



        //yearly report
        $y_o_result = DB::table('orders')
            ->select(DB::raw('count(*) as total_monthly_orders, order_year'))
            ->where('vendor_id', auth()->user()->id)
            ->groupBy('order_year')
            ->get();

        $yearlyCategories = [];
        $yearlyData = [];
        foreach ($y_o_result as $list) {
            //we are going to append 01-01 to every year so it becomes a valid date time object
            $yearlyCategories[] = $list->order_year . '-01-01';
            $yearlyData[] = $list->total_monthly_orders;
        }

        $arr['yearly_categories'] = json_encode($yearlyCategories); //Encode for use in javascript
        $arr['yearly_orders'] = json_encode($yearlyData); //Encode for use in javascript

        //today sales
        $date = date('d/m/Y');
        $current_date = date('m-d-Y');

        $today_sale = DB::table('orders')
            ->where('order_date', $date)
            ->where('vendor_id', auth()->user()->id)
            ->where('status', 'Delivered')
            ->sum('grand_total', '-', 'delivery_charge');

        //today orders
        $today_orders = DB::table('orders')
            ->where('order_date', $date)
            ->where('vendor_id', auth()->user()->id)
            ->where('status', 'Delivered')
            ->count('id');

        //Active Campaign
        $active_campaign = DB::table('campaigns')
            ->where('status', 'Active')
            ->where('end_date', '>', $current_date)
            ->count('id');
        //Stock out Pro
        $stockOut_pro = DB::table('products')
            ->where('vendor_id', auth()->user()->id)
            ->where('product_quantity', '<', '1')
            ->count();


        //stock out product list
        $products = DB::table('products')
            ->join('categories', 'products.category_id', 'categories.id')
            ->join('users', 'products.vendor_id', 'users.id')
            ->where('products.product_quantity', '<', '1')
            ->select('categories.category_name', 'users.name', 'products.*')
            ->orderBy('products.id', 'DESC')
            ->get();

        return view('vendor.dashboard', $arr, compact('today_sale', 'today_orders', 'active_campaign', 'stockOut_pro', 'products'));
    }

    public function viewProfile()
    {
        $profileInformation = User::where('id', auth()->user()->id)->first();
        return view('vendor.profileInformation.view', compact('profileInformation'));
    }

    public function viewProfileImage()
    {
        $profileInformation = User::where('id', auth()->user()->id)->first();
        return view('vendor.profileInformation.image');
    }

    public function editProInfo($id)
    {
        $decrypt_id = decrypt($id);
        $data['user'] = User::where('id', $decrypt_id)->first();
        return view('vendor.profileInformation.editProfile', $data);
    }

    public function updateProInfo(Request $request, $id)
    {
        try {
            if (auth()->user()->demo_id == 1) {
                session()->flash('error', 'Demo account are not change anything! thanks');
                return redirect()->route('vendor.view.profile');
            } else {
                // Decrypt the user ID
                $decrypt_id = decrypt($id);

                // Find the user
                $user = User::find($decrypt_id);

                // Validate the input data
                $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|max:255|unique:users,email,' . $decrypt_id,
                ]);

                // Update user data
                $user->name = $request->name;
                $user->email = $request->email;
                $user->mobile = $request->mobile;
                $user->address = $request->address;
                $user->user_description = $request->description;
                $user->user_fb = $request->facebook;
                $user->user_website = $request->website;
                $user->country = $request->country; // Add this line

                // Handle profile picture upload
                if ($request->hasFile('image')) {
                    $path = 'storage/users-avatar/';
                    $img = $request->file('image');
                    $file_name = rand(0000, 9999) . '-' . $img->getFilename() . '.' . $img->getClientOriginalExtension();
                    $img->move($path, $file_name);
                    $user->avatar = $file_name;
                }

                // Password update logic
                if ($request->filled('cur_password') && $request->filled('new_password') && $request->filled('conf_password')) {
                    $db_pass = auth()->user()->password; // Get the current hashed password
                    $old_pass = $request->cur_password; // Get the current password input
                    $new_pass = $request->new_password; // Get the new password input
                    $confirm_pass = $request->conf_password; // Get the confirmation password input

                    // Check if the current password matches
                    if (Hash::check($old_pass, $db_pass)) {
                        // Check if new password matches confirmation password
                        if ($new_pass == $confirm_pass) {
                            // Hash and update the new password
                            $user->password = Hash::make($new_pass);
                            $user->save(); // Save the updated user data

                            auth()->logout(); // Log out the user after password update
                            flash()->addSuccess('Passwort erfolgreich aktualisiert. Bitte melden Sie sich erneut an.');
                            return redirect()->route('login'); // Redirect to the login page
                        } else {
                            flash()->addError('Neues Passwort und Bestätigungspasswort stimmen nicht überein.');
                            return redirect()->back();
                        }
                    } else {
                        flash()->addError('Aktuelles Passwort stimmt nicht überein.');
                        return redirect()->back();
                    }
                }


                // Save the updated user data
                $user->save();
                session()->flash('success', 'Informationen erfolgreich aktualisiert');
                return redirect()->back();
            }
        } catch (\Exception $e) {
            flash()->addError('Etwas ist schief gelaufen: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function proImageStore(Request $request)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('vendor.view.profile');
        } else {
            $request->validate([
                'image' => 'mimes:jpeg,png',
            ]);

            $auth_id = auth()->user()->id;
            $user = User::findOrFail($auth_id);

            if ($request->hasFile('image')) {

                $path = 'storage/users-avatar/';
                $img = $request->file('image');
                $file_name = rand(0000, 9999) . '-' . $img->getFilename() . '.' . $img->getClientOriginalExtension();
                // Image::make($img)->resize(100, 100)->save(public_path('images/profile/').$file_name);
                $img->move($path, $file_name);

                $user->avatar = $file_name;

            }
            $user->save();
            session()->flash('success', 'Bild erfolgreich hochgeladen');
            return redirect()->route('vendor.view.profile');
        }

    }

    public function uploadHeaderImage(Request $request)
{
    $user = Auth::user();

    // Validate the uploaded file
    $request->validate([
        'header_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);


    // Handle profile picture upload
    if ($request->hasFile('header_image')) {

        $img = $request->file('header_image');
        $path = 'images/user-header-image/';
        $file_name = rand(0000, 9999) . '-' . $img->getClientOriginalName();
        $img->move($path, $file_name);

        $user->header_image = $file_name;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Headerbild erfolgreich hochgeladen!',
            'file' => $file_name
        ]);

    }
}
}
