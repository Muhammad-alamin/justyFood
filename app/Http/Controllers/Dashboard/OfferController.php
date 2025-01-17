<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Mail\OfferCreated;
use App\Models\Offer;
use App\Models\OfferCounter;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Mail;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::with(['customer', 'product'])
            ->whereHas('product', function ($query) {
                $query->where('food_owner_id', auth()->id());
            })
            ->get(); // Eager load relationships with a condition

        return view('front.dashboard.offer.index', compact('offers'));
    }
    public function get()
    {
        $offers = Offer::with(['foodOwner', 'product'])
            ->whereHas('product', function ($query) {
                $query->where('customer_id', auth()->id());
            })
            ->get(); // Eager load relationships with a condition

        return view('front.dashboard.offer.get', compact('offers'));
    }
    public function statusUpdate(Request $request, $id)
    {
        $offer = Offer::findOrFail($id);
        $offer->offer_status = $request->status;
        $offer->save();

        return response()->json([
            'success' => true,
            'message' => 'Offer status updated successfully!'
        ]);
    }



    public function create()
    {
        $vendorId = auth()->id(); // Replace with the actual method to get the vendor's ID
        $data['users'] = User::where('role_as', null)->where('id', '!=', $vendorId)->get();
        $data['products'] = Product::where('vendor_id', $vendorId)
            ->where('product_status', 'Active')
            ->get();
        return view('front.dashboard.offer.create', $data);
    }



    public function edit($id)
    {
        $offer = Offer::with(['customer', 'product'])->findOrFail($id);

        // Fetch customers and products to populate the dropdowns
        $customers = User::where('role_as', null)->where('id', '!=', auth()->id())->get(); // Assuming customers have a 'role' field
        $products = Product::where('vendor_id', auth()->id())->get(); // Products owned by the authenticated user

        return view('front.dashboard.offer.edit', compact('offer', 'customers', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'customer_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'offer_quantity' => 'required|integer|min:1',
            'offer_note' => 'required|string|max:4000',
        ]);

        // Get the current counter value
        $offerCounter = OfferCounter::first();
        if (!$offerCounter) {
            $offerCounter = new OfferCounter();
            $offerCounter->save();
        }

        // Increment the counter
        $offerCounter->increment('counter');

        // Generate offer_code based on incremented counter
        $offerCode = $offerCounter->counter;

        // Create a new offer record
        $offer = new Offer();
        $offer->food_owner_id = auth()->id(); // Assuming the food owner is the currently authenticated user
        $offer->customer_id = $request->customer_id;
        $offer->product_id = $request->product_id;
        $offer->offer_quantity = $request->offer_quantity;
        $offer->offer_note = $request->offer_note;
        $offer->offer_status = 'Pending'; // Default status
        $offer->offer_code = $offerCode; // Set the dynamic offer code
        $offer->save();

        // Get customer and food owner details
        $customer = $offer->customer;
        $foodOwner = auth()->user();

        // Send email notification with offer_code
        Mail::to($customer->email)->send(new OfferCreated($customer, $foodOwner, $offer, $offerCode));

        // Redirect back with a success message
        return redirect()->route('front.offer.index')
            ->with('success', 'Offer created successfully!');
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'offer_quantity' => 'required|integer|min:1',
            'offer_note' => 'required|string|max:4000',
        ]);

        $offer = Offer::findOrFail($id);

        $offer->update([
            'customer_id' => $request->customer_id,
            'product_id' => $request->product_id,
            'offer_quantity' => $request->offer_quantity,
            'offer_note' => $request->offer_note,
            'offer_status' => 'Pending', // Reset status to Pending on update
        ]);

        return redirect()->route('front.offer.index')->with('success', 'Offer updated successfully!');
    }


    public function delete($encryptedId)
    {
        // Decrypt the product ID
        $productId = decrypt($encryptedId);

        // Find the product in the database
        $product = Product::findOrFail($productId);

        // Check if the user is the owner of the product (optional, depending on your authorization logic)
        if ($product->vendor_id != auth()->id()) {
            session()->flash('error', 'You are not authorized to delete this product.');
            return redirect()->route('front.addlisting.index');
        }

        // Delete the thumbnail image from the storage if it exists
        if ($product->product_thumbnail_image && file_exists(public_path('images/products/' . $product->product_thumbnail_image))) {
            unlink(public_path('images/products/' . $product->product_thumbnail_image));
        }

        $images = json_decode($product->product_image);
        $path = 'images/products/';

        foreach ($images as $eachImage) {
            unlink($path . $eachImage);
        }
        // Delete the product from the database
        $product->delete();

        // Return a success message and redirect
        session()->flash('success', 'Product deleted successfully.');
        return redirect()->route('front.addlisting.index');
    }
}
