<?php

namespace App\Http\Controllers\Vendor;


use App\Http\Controllers\Controller;
use App\Models\Cupon;
use App\Models\Product;
use Auth;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;

class CouponsController extends Controller
{
    public function addCoupon(Request $request)
    {
        if ($request->isMethod('post')) {
            if (auth()->user()->demo_id == 1) {
                session()->flash('error', 'Demo-Konto kann nichts ändern! Danke');
                return redirect('/vendor/view-coupons')->with('error', 'Demo-Konto kann nichts ändern! Danke');
            } else {
                $data = $request->all();

                // Validation rules
                $rules = [
                    'coupon_code' => 'required',
                    'coupon_amount' => 'required',
                    'amount_type' => 'required',
                    'expiry_date' => 'required',
                    'product_id' => 'required', // Check if product belongs to vendor
                ];

                $validator = Validator::make($data, $rules);

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                // Check if the product already has a coupon
                $existingCoupon = Cupon::where('coupon_product_id', $data['product_id'])->first();

                if ($existingCoupon) {
                    session()->flash('error', 'Dieses Produkt hat bereits ein Gutschein!');
                    return redirect('/vendor/view-coupons')->with('error', 'Dieses Produkt hat bereits ein Gutschein!');
                }

                // If no existing coupon found, proceed to add the new coupon
                $coupon = new Cupon();
                $coupon->coupon_code = $data['coupon_code'];
                $coupon->amount = $data['coupon_amount'];
                $coupon->amount_type = $data['amount_type'];
                $coupon->expiry_date = $data['expiry_date'];
                $coupon->coupon_product_id = $data['product_id'];  // Store the selected product ID
                $coupon->coupon_vendor_id = Auth::id(); // Store the authenticated vendor's ID
                $coupon->save();

                session()->flash('success', 'Coupon wurde erfolgreich hinzugefügt.');
                return redirect('/vendor/view-coupons');
            }
        }

        // Get the products for the authenticated vendor
        $vendor_id = Auth::id();
        $products = Product::where('vendor_id', $vendor_id)->get();

        return view('vendor.coupons.add_coupon', compact('products')); // Pass the products to the view
    }


    public function viewCoupons()
    {
        $coupons = Cupon::get();
        return view('vendor.coupons.view_coupons')->with(compact('coupons'));
    }

    public function updateStatus(Request $request, $id = null)
    {
        $data = $request->all();
        Cupon::where('id', $data['id'])->update(['status' => $data['status']]);
        session()->flash('success', 'Coupon-Status wurde erfolgreich aktualisiert.');
    }

    public function editCoupon(Request $request, $id = null)
    {
        $d_id = decrypt($id);

        $couponDetails = Cupon::find($d_id);

        if (!$couponDetails) {
            session()->flash('flash_message_error', 'Coupon nicht gefunden.');
            return redirect('/vendor/view-coupons');
        }

        if ($request->isMethod('post')) {
            if (auth()->user()->demo_id == 1) {
                session()->flash('error', 'Demo-Konto kann nichts ändern! Danke');
                return redirect('/vendor/view-coupons');
            } else {
                $data = $request->all();

                // Validation rules
                $rules = [
                    'coupon_code' => 'required',
                    'coupon_amount' => 'required',
                    'amount_type' => 'required',
                    'expiry_date' => 'required',
                    'product_id' => 'required', // Check if product belongs to vendor
                ];

                $validator = Validator::make($data, $rules, );

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                $couponDetails->coupon_code = $data['coupon_code'];
                $couponDetails->amount = $data['coupon_amount'];
                $couponDetails->amount_type = $data['amount_type'];
                $couponDetails->expiry_date = $data['expiry_date'];
                $couponDetails->coupon_product_id = $data['product_id'];  //Store the selected product ID
                $couponDetails->coupon_vendor_id = Auth::id();
                $couponDetails->save();

                session()->flash('success', 'Coupon wurde erfolgreich aktualisiert.');
                return redirect('/vendor/view-coupons');
            }
        }
        // Get the products for the authenticated vendor
        $vendor_id = Auth::id();
        $products = Product::where('vendor_id', $vendor_id)->get();
        return view('vendor.coupons.edit_coupon', compact('couponDetails', 'products')); //Pass the products to the view
    }

    public function deleteCoupon($id = null)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo-Konto kann nichts ändern! Danke');
            return redirect()->back();
        } else {
            $d_id = decrypt($id);
            Cupon::where(['id' => $d_id])->delete();
            session()->flash('success', 'Coupon wurde erfolgreich gelöscht.');
            return redirect()->back();
        }
    }
}
