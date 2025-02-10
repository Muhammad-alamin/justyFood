<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cupon;
use App\Models\Product;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;


class CuponsController extends Controller
{
    public function applyCoupon(Request $request)
    {
        if ($request->ajax()) {
            $couponCode = $request->coupon_code;
            $productPrice = $request->product_price;
            $productId = $request->product_id; // Get the product ID from the request

            // Get today's date in Y-m-d format
            $today = Carbon::now()->format('Y-m-d');

            // Find the coupon
            $coupon = Cupon::where('coupon_code', $couponCode)
                ->where('status', 1)
                ->where('coupon_product_id', $productId) // Check if the product_id matches
                ->whereDate(DB::raw("STR_TO_DATE(expiry_date, '%d-%m-%Y')"), '>=', $today)
                ->first();

            if ($coupon) {
                // Calculate the discounted price
                if ($coupon->amount_type == 'Percentage') {
                    $discountedPrice = $productPrice - ($productPrice * ($coupon->amount / 100));
                } else {
                    $discountedPrice = $productPrice - $coupon->amount;
                }
                return response()->json([
                    'valid' => true,
                    'discounted_price' => $discountedPrice,
                    'message' => 'Gutschein erfolgreich angewendet!',
                    'type' => 'success', // Indicate success
                ]);
            } else {
                return response()->json([
                    'valid' => false,
                    'message' => 'Ungültiger oder abgelaufener Gutschein oder nicht für dieses Produkt gültig.',
                    'type' => 'error',  // Indicate error
                ]);
            }
        }

        return response()->json([
            'valid' => false,
            'message' => 'Ungültige Anfrage.',
            'type' => 'error',  // Indicate error
        ]);
    }
}
