<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\Else_;
use Chatify\Facades\ChatifyMessenger as Chatify;


class DashboardController extends Controller
{

    public function chatbox($id)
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
            $user = User::findOrFail($userId);

            // Validate the input data
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,' . $userId,
                'mobile' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:255',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            // Update user data
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->mobile = $request->input('mobile');
            $user->address = $request->input('address');

            // Check if a new password is provided
            if ($request->filled('password')) {
                $user->password = bcrypt($request->input('password'));
            }

            // Handle profile picture upload
            if ($request->hasFile('image')) {

                $path = 'images/profile/';
                $img = $request->file('image');
                $file_name = rand(0000, 9999) . '-' . $img->getFilename() . '.' . $img->getClientOriginalExtension();
                // Image::make($img)->resize(100, 100)->save(public_path('images/profile/').$file_name);
                $img->move($path, $file_name);

                $user->avatar = $file_name;

            }

            // Save the updated user data
            $user->save();

            // Redirect back with a success message
            return redirect()->back()->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            // Handle errors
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



}
