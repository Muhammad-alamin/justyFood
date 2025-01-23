<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ChMessage;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Product;
use App\Models\Rating;
use App\Models\VendoRating;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Shadcn\UI\Components\Toast;
use Flasher\Prime\FlasherInterface;



class RatingController extends Controller
{
    public function addRating(Request $request)
{
    if ($request->isMethod('post')) {
        $data = $request->all();

        // Check if user is logged in
        if (!Auth::check()) {
            flash()->addError('Bitte melden Sie sich an, um dieses Produkt zu bewerten');
            return redirect()->back();
        }

        // Check if the user has already rated this product
        $ratingCount = Rating::where(['user_id' => Auth::user()->id, 'product_id' => $data['pro_id']])->count();
        if ($ratingCount > 0) {
            flash()->addError('Ihre Bewertung für dieses Produkt existiert bereits');
            return redirect()->back();
        }

        // Retrieve product details to get vendor ID
        $product = Product::find($data['pro_id']);
        if (!$product) {
            flash()->addError('Produkt nicht gefunden');
            return redirect()->back();
        }

        $vendorId = $product->vendor_id;

        // Retrieve the order details if the product was purchased
        $orderDetails = OrderDetails::where([
            'user_id' => Auth::user()->id,
            'product_id' => $data['pro_id']
        ])->first();

        $purchaseDate = null;
        $paidStatus = false;

        if ($orderDetails) {
            $order = Order::where('id', $orderDetails->order_id)->first();
            if ($order && $order->status === 'Paid') {
                $paidStatus = true;
                $purchaseDate = Carbon::parse($order->order_date);
            }
        }

        // Check if the user and seller exchanged at least two messages
        $messageCount = ChMessage::where(function ($query) use ($vendorId) {
            $query->where('from_id', Auth::user()->id)
                ->where('to_id', $vendorId);
        })->orWhere(function ($query) use ($vendorId) {
            $query->where('from_id', $vendorId)
                ->where('to_id', Auth::user()->id);
        })->count();

        $messageInteraction = $messageCount >= 2;

        // Verify that at least one condition is met and the evaluation period has not expired
        if ((!$paidStatus && !$messageInteraction) || ($purchaseDate && Carbon::now()->diffInDays($purchaseDate) > 30)) {
            flash()->addInfo('Sie müssen dieses Produkt entweder kaufen oder mindestens zwei Nachrichten mit dem Verkäufer innerhalb von 30 Tagen austauschen, um dieses Produkt zu bewerten.');
            return redirect()->back();
        }

        // Proceed with saving the rating
        $rating = new Rating();
        $rating->rating = $data['rating'];
        $rating->user_id = Auth::user()->id;
        $rating->product_id = $data['pro_id'];
        $rating->review = $data['review'];
        $rating->rating_status = 'Active';
        $rating->rating_approval = 'Approved';

        // Handle image upload
        if ($request->hasFile('image')) {
            $products = $request->file('image');
            $getProduct = [];

            foreach ($products as $eachProduct) {
                $path = 'images/rating/images/';
                $file_name = rand(0000, 9999) . '-' . $eachProduct->getClientOriginalName();
                $eachProduct->move($path, $file_name);
                $getProduct[] = $file_name;
            }

            $rating->rating_image = json_encode($getProduct);
        }

        $rating->save();

        flash()->addSuccess('Vielen Dank für die Bewertung dieses Produkts');
        return redirect()->back();
    }
}
}
