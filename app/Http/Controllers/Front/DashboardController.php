<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Brian2694\Toastr\Facades\Toastr;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\Else_;
use Chatify\Facades\ChatifyMessenger as Chatify;
use Illuminate\Support\Facades\Session;



class DashboardController extends Controller
{

    public function frontToggleTheme(Request $request)
    {
        $request->validate([
             'current_theme' => 'required|in:dark,light',
        ]);

        $currentTheme = $request->input('current_theme');
        $newTheme = ($currentTheme === 'dark') ? 'light' : 'dark';

        Session::put('theme', $newTheme);

        return response()->json(['new_theme' => $newTheme]);
    }
    public function chatbox($id = null)
    {

        $messenger_color = Auth::user()->messenger_color;
        return view('front.dashboard.chatbox', [
            'id' => $id ?? 0,
            'messengerColor' => $messenger_color ? $messenger_color : Chatify::getFallbackColor(),
            'dark_mode' => Auth::user()->dark_mode < 1 ? 'light' : 'dark',
        ]);
    }

    public function index($id)
    {
        $decrypt_id = Crypt::decryptString($id);

        if (!$decrypt_id) {
            return 'Something Went Wrong';
        }

        // Get the user details
        $user = User::where('id', $decrypt_id)->first();

        if (!$user) {
            return 'User Not Found';
        }

        // Count total orders for the user
        $orderCount = Order::where('user_id', $decrypt_id)->count();

        // Get monthly order statistics
        $monthlyOrders = Order::selectRaw("
    CASE
        WHEN order_month = 'January' THEN '2024-01-01'
        WHEN order_month = 'February' THEN '2024-02-01'
        WHEN order_month = 'March' THEN '2024-03-01'
        WHEN order_month = 'April' THEN '2024-04-01'
        WHEN order_month = 'May' THEN '2024-05-01'
        WHEN order_month = 'June' THEN '2024-06-01'
        WHEN order_month = 'July' THEN '2024-07-01'
        WHEN order_month = 'August' THEN '2024-08-01'
        WHEN order_month = 'September' THEN '2024-09-01'
        WHEN order_month = 'October' THEN '2024-10-01'
        WHEN order_month = 'November' THEN '2024-11-01'
        WHEN order_month = 'December' THEN '2024-12-01'
        ELSE NULL
    END as formatted_month, COUNT(*) as total
")
            ->where('user_id', $decrypt_id)
            ->groupBy('formatted_month')
            ->pluck('total', 'formatted_month');




        // Count total wishlists for the user
        $wishlistCount = Wishlist::where('user_id', $decrypt_id)->count();

        // Count total listings for the user based on vendor_id
        $listingCount = Product::where('vendor_id', $decrypt_id)->count();

        // Pass data to the view
        return view('front.dashboard.index', [
            'user' => $user,
            'orderCount' => $orderCount,
            'monthlyOrders' => $monthlyOrders,
            'wishlistCount' => $wishlistCount,
            'listingCount' => $listingCount,
        ]);
    }

    public function editProfile($id)
    {

        $decrypt_id = decrypt($id);

        if ($decrypt_id) {

            $data['userId'] = User::where('id', $decrypt_id)->first();
        } else {
            return 'Something Went wrong';
        }
        return view('front.dashboard.editProfile', $data);
    }

    public function updateProfile(Request $request, $id)
    {
        try {
            // Decrypt the user ID
            $userId = decrypt($id);

            // Find the user
            $user = User::find($userId);

            // Validate the input data
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,' . $userId,
            ]);

            // Update user data
            $user->name = $request->name;
            $user->email = $request->email;
            $user->mobile = $request->mobile;
            $user->address = $request->address;
            $user->user_description = $request->description;
            $user->user_fb = $request->facebook;
            $user->user_website = $request->website;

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
                        return redirect()->route('login'); // Redirect to the login page
                    } else {
                        Toastr::error('New password and confirmation password do not match.', 'error', ["positionClass" => "toast-top-right"]);
                        return redirect()->back();
                    }
                } else {
                    Toastr::error('Current password does not match.', 'error', ["positionClass" => "toast-top-right"]);
                    return redirect()->back();
                }
            }


            // Save the updated user data
            $user->save();

            Toastr::success('Profile updated successfully!', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect()->back()->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }



    public function orders()
    {
        $user_id = Auth::user()->id;

        $data['orders'] = Order::with('order_details')->where('user_id', $user_id)->get();

        return view('front.customerInformation.orders', $data);
    }


    public function invoice($id)
    {
        $order_id = Crypt::decryptString($id);
        // Fetch the order with its details and the associated product
        $data['invoices'] = Order::with(['order_details.product'])->find($order_id);

        return view('front.customerInformation.invoice', $data);
    }


    public function invoicePrint($id)
    {
        $order_id = Crypt::decryptString($id);
        $data['invoices'] = Order::with('order_details')->find($order_id);
        return view('front.customerInformation.invoicePrint', $data);
    }
    public function details($id)
    {
        $order_id = Crypt::decryptString($id);

        $data['order'] = Order::with('order_details', 'billingAdd', 'shippingAdd')->find($order_id);
        $data['orders'] = Order::where('id', $order_id)->first();
        //       $data['order'] = DB::table('orders')
//           ->join('order_details','orders.id', 'order_details.order_id')
//           ->join('billing_addresses','orders.id', 'billing_addresses.order_id')
//           ->join('shipping_addresses','orders.id', 'shipping_addresses.order_id')
//           ->select('shipping_addresses.*','billing_addresses.*','order_details.*','orders.*')
//           ->find($order_id,'DESC')
//           ->get();

        return view('front.customerInformation.orderDetails', $data);
    }

    public function address()
    {
        $user_id = Auth::user()->id;

        if ($user_id) {
            $data['address'] = User::where('id', '=', $user_id)->first();

        } else {
            'nothing data found';
        }
        return view('front.customerInformation.address', $data);
    }

    public function edit($id)
    {
        $user_id = decrypt($id);
        $data['users'] = User::find($user_id);
        return view('front.customerInformation.editAddress', $data);
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->demo_id == 1) {
            Toastr::error('Demo account are not change anything!', 'error', ["positionClass" => "toast-top-right"]);
            return redirect()->route('customer.address');
        } else {
            $user_id = decrypt($id);

            $cusAdd = User::find($user_id);

            $cusAdd->name = $request->name;
            $cusAdd->email = $request->email;
            $cusAdd->mobile = $request->mobile;
            $cusAdd->country = $request->country;
            $cusAdd->address = $request->address;
            $cusAdd->city = $request->city;
            $cusAdd->state = $request->state;
            $cusAdd->zip = $request->zip;
            $cusAdd->status = 'Active';
            $cusAdd->save();

            return redirect()->route('customer.address');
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
            $path = public_path('images/user-header-image/');
            $file_name = rand(0000, 9999) . '-' . $img->getClientOriginalName();
            $img->move($path, $file_name);

            $user->header_image = $file_name;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Header image uploaded successfully!',
                'file' => $file_name
            ]);

        }

        return response()->json(['success' => false, 'message' => 'Failed to upload header image.']);
    }

}
