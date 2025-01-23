<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\OrderNotification;
use App\Mail\OrderNotificationVendor;
use App\Mail\ReceiveContactInfo;
use App\Mail\RfqSellerNotification;
use App\Models\Wishlist;
use App\Models\Attributes;
use App\Models\BidRfq;
use App\Models\BrandCommission;
use App\Models\Category;
use App\Models\ContactUs;
use App\Models\FooterContent;
use App\Models\Order;
use App\Models\OrderRequest;
use App\Models\ParentSubCategory;
use App\Models\Product;
use App\Models\Rfq;
use App\Models\Slider;
use App\Models\User;
use App\Models\VendoRating;
use App\Models\VendorProfit;
use App\Models\ZipCoordinate;
use Auth;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Stripe\Stripe;
use Illuminate\Support\Facades\Session;
use Flasher\Prime\FlasherInterface;


class HomeController extends Controller
{


    public function privecyPolicy()
    {
        return view('front.corporation.privacypolicy');
    }
    public function generalTermsCondition()
    {
        return view('front.corporation.generalTermsCondition');
    }
    public function disclosure()
    {
        return view('front.corporation.disclosure');
    }
    public function faq()
    {
        return view('front.corporation.faq');
    }
    public function aboutus()
    {
        return view('front.corporation.aboutus');
    }
    public function blog()
    {
        return view('front.corporation.blog');
    }
    public function contactus()
    {
        return view('front.corporation.contactus');
    }

    public function seeallcategories()
    {
        // Fetch all categories
        $categories = DB::table('categories')->get();

        return view('front.allcategories', compact('categories'));
    }


    public function contactusStore(Request $request)
{
    // Validate the request data
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'customer_email' => 'required|email',
        'description' => 'required',
    ]);

    // Save the data into the `contact_us` table
    ContactUs::create([
        'customer_name' => $request->customer_name,
        'customer_email' => $request->customer_email,
        'description' => $request->description,
    ]);

    // Send email to admin
    Mail::send('emails.contact', ['user' => $request], function ($message) {
        $message->to('hello@justyfood.de')
            ->subject('Neue Kontaktformular-Einsendung');
    });

    flash()->addSuccess('Ihre Nachricht wurde erfolgreich gesendet!');

    return redirect()->route('home');
}
    public function index()
    {
        // Fetch 8 categories for homepage display
        $homepageCategories = Category::where('display_homepage', 1) // Only categories marked to display on the homepage
            ->orderBy('created_at', 'desc') // Optionally order by creation date
            ->take(8) // Limit to 8 categories
            ->get();

        // Fetch products with quantity less than 3 and not zero, excluding inactive products
        $lowStockProducts = Product::where('product_quantity', '>', 0)
            ->where('product_quantity', '<', 4)
            ->where('product_status', '!=', 'Inactive') // Exclude inactive products
            ->orderBy('created_at', 'desc') // Sort as per your preference
            ->get();

        // Fetch products expiring in the next 3 days with non-zero or null quantity, excluding inactive products
        $threeDaysBeforeExpireProducts = Product::where(function ($query) {
            $query->where('product_quantity', '>', 0)
                ->orWhereNull('product_quantity'); // Check for NULL values
        })
            ->where('product_expires', '<=', Carbon::now()->addDays(3))
            ->where('product_expires', '>=', Carbon::now()) // Ensure expiration is still in the future
            ->where('product_status', '!=', 'Inactive') // Exclude inactive products
            ->orderBy('product_expires', 'desc') // Optional: Sort by expiration date
            ->get();

        // Fetch products where current time is between start_time and end_time with non-zero or null quantity, excluding inactive products
        $pickupAvailableProducts = Product::where(function ($query) {
            $query->where('product_quantity', '>', 0)
                ->orWhereNull('product_quantity'); // Check for NULL values
        })
            ->whereTime('pickup_start_time', '<=', Carbon::now()->toTimeString())
            ->whereTime('pickup_end_time', '>=', Carbon::now()->toTimeString())
            ->where('product_status', '!=', 'Inactive') // Exclude inactive products
            ->orderBy('pickup_start_time', 'desc')
            ->get();

        // Fetch the latest 6 products with non-zero or null quantity, excluding inactive products
        $latestProducts = Product::where(function ($query) {
            $query->where('product_quantity', '>', 0)
                ->orWhereNull('product_quantity'); // Check for NULL values
        })
            ->where('product_status', '!=', 'Inactive') // Exclude inactive products
            ->orderBy('created_at', 'desc')
            ->get();



        $sliders = Slider::all();
        $categories = Category::with(['parentSubcategories.childSubcategories'])->get();
        return view("front.home", compact('categories', 'sliders', 'homepageCategories', 'latestProducts', 'lowStockProducts', 'threeDaysBeforeExpireProducts', 'pickupAvailableProducts'));
    }

    // Controller Method
    public function updateWishlist(Request $request, FlasherInterface $flasher)
{
    if ($request->ajax()) {
        $data = $request->all();

        if (!Auth::check()) {
            return response()->json([
                'status' => false,
                'action' => 'error',
                'message' => 'Sie müssen angemeldet sein, um Produkte zur Wunschliste hinzuzufügen',
                'type' => 'error',
            ]);
        }

        $countWishlist = Wishlist::where(['user_id' => Auth::user()->id, 'w_product_id' => $data['product_id']])->count();
        if ($countWishlist == 0) {
            // Add product to wishlist
            $wishlist = new Wishlist();
            $wishlist->user_id = Auth::user()->id;
            $wishlist->w_product_id = $data['product_id'];
            $wishlist->save();
            return response()->json([
                'status' => true,
                'action' => 'add',
                'message' => 'Produkt zur Wunschliste hinzugefügt',
                'type' => 'success',
            ]);

        } else {
            // Remove product from wishlist
            Wishlist::where(['user_id' => Auth::user()->id, 'w_product_id' => $data['product_id']])->delete();
            return response()->json([
                'status' => true,
                'action' => 'remove',
                'message' => 'Produkt von der Wunschliste entfernt',
                'type' => 'error',
            ]);
        }
    }
    return response()->json([
        'status' => false,
        'action' => 'error',
        'message' => 'Fehler beim Aktualisieren der Wunschliste',
        'type' => 'error',
    ]); // Handle non-ajax requests
}
    public function getWishlistCount()
    {
        $count = 0;
        if (Auth::check()) {
            $count = Wishlist::where('user_id', Auth::user()->id)->count();
        }
        return response()->json(['count' => $count]);
    }




    // Controller function
    public function searchProductNames(Request $request)
    {
        $searchTerm = $request->get('term');

        $products = Product::where('product_name', 'LIKE', '%' . $searchTerm . '%')
            ->where(function ($query) {
                $query->whereNull('product_quantity') // Include products with NULL quantity
                    ->orWhere('product_quantity', '>', 0); // Exclude products with 0 quantity
            })
            ->where('product_status', '!=', 'Inactive') // Exclude products with status Inactive
            ->take(10) // Limit results
            ->pluck('product_name'); // Retrieve only product names

        return response()->json($products);
    }


    public function searchZipcodeNames(Request $request)
    {
        $searchTerm = $request->get('term');

        $locations = ZipCoordinate::where('zipcode', 'LIKE', '%' . $searchTerm . '%')
            ->orWhere('name', 'LIKE', '%' . $searchTerm . '%')
            ->take(10) // Limit the results
            ->get(['zipcode', 'name']); // Fetch only the necessary fields

        // Format the response as an array of objects
        $formattedLocations = $locations->map(function ($location) {
            return [
                'zipcode' => $location->zipcode,
                'name' => $location->name
            ];
        });

        return response()->json($formattedLocations);
    }


}
