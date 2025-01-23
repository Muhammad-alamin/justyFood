<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\User;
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
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('vendor.view.profile');
        } else {
            $decrypt_id = decrypt($id);
            $request->validate([
                'name' => 'required',
                'country' => 'required',
                'email' => 'required|unique:users,email,' . $decrypt_id,
                'password' => 'confirmed'
            ]);

            $user = User::findOrFail($decrypt_id);

            $user->name = $request->name;
            $user->email = $request->email;
            $user->mobile = $request->mobile;
            $user->address = $request->address;
            $user->country = $request->country;
            $user->city = $request->city;
            $user->state = $request->state;
            $user->zip = $request->zip;
            //        $user->role_as = $request->role_as;
            $user->nid = $request->nid;
            $user->status = $request->status;
            $user->user_fb = $request->facebook;
            $user->user_website = $request->website;
            if ($request->has('password') && $request->password != null) {

                $user->password = Hash::make($request->password);
            }
            $user->save();
            session()->flash('success', 'Informationen erfolgreich aktualisiert');
            return redirect()->route('vendor.view.profile');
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
}
