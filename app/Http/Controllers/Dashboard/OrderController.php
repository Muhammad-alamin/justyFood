<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $orders = \DB::table('orders')->where('user_id', $userId)->get();

        return view('front.dashboard.orders.index', compact('orders'));
    }

    public function details($id)
    {
        // Decrypt the order ID
        $d_id = decrypt($id);

        // Fetch the order details
        $order = Order::findOrFail($d_id);

        // Fetch the associated order items
        $orderDetails = OrderDetails::where('order_id', $d_id)->get();

        // Fetch the user details using the user_id from the orders table
        $user = User::find($order->user_id);

        // Pass data to the view
        return view('front.dashboard.orders.details', compact('order', 'orderDetails', 'user'));
    }

    public function print($id)
    {
        // Decrypt the order ID
        $d_id = decrypt($id);

        // Fetch the order details
        $order = Order::findOrFail($d_id);

        // Fetch the associated order items
        $orderDetails = OrderDetails::where('order_id', $d_id)->get();

        // Fetch the user details using the user_id from the orders table
        $user = User::find($order->user_id);

        // Pass data to the view
        return view('front.dashboard.orders.print', compact('order', 'orderDetails', 'user'));
    }

}
