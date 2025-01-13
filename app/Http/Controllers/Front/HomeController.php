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
                ->subject('New Contact Form Submission');
        });

        Toastr::success('Your message has been sent successfully!', 'Success', ["positionClass" => "toast-top-right"]);

        return redirect()->route('home');
    }
    public function index()
    {
        // Fetch 8 categories for homepage display
        $homepageCategories = Category::where('display_homepage', 1) // Only categories marked to display on the homepage
            ->orderBy('created_at', 'desc') // Optionally order by creation date
            ->take(8) // Limit to 8 categories
            ->get();

        // Fetch products with quantity less than 3
        $lowStockProducts = Product::where('product_quantity', '<', 4)
            ->orderBy('created_at', 'desc') // Sort as per your preference
            ->get();

        // Fetch products expiring in the next 3 days
        $threeDaysBeforeExpireProducts = Product::where('product_expires', '<=', Carbon::now()->addDays(3))
            ->where('product_expires', '>=', Carbon::now()) // Ensure expiration is still in the future
            ->orderBy('product_expires', 'asc') // Optional: Sort by expiration date
            ->get();

        // Fetch products where current time is between start_time and end_time
        $pickupAvailableProducts = Product::whereTime('pickup_start_time', '<=', Carbon::now()->toTimeString())
            ->whereTime('pickup_end_time', '>=', Carbon::now()->toTimeString())
            ->orderBy('pickup_start_time', 'asc')
            ->get();
        // Fetch the latest 6 products
        $latestProducts = Product::orderBy('created_at', 'asc')
            ->take(6)
            ->get();
        $sliders = Slider::all();
        $categories = Category::with(['parentSubcategories.childSubcategories'])->get();
        return view("front.home", compact('categories', 'sliders', 'homepageCategories', 'latestProducts', 'lowStockProducts', 'threeDaysBeforeExpireProducts', 'pickupAvailableProducts'));
    }

    // Controller Method
    public function updateWishlist(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();

            $countWishlist = Wishlist::where(['user_id' => Auth::user()->id, 'w_product_id' => $data['product_id']])->count();
            if ($countWishlist == 0) {
                // Add product to wishlist
                $wishlist = new Wishlist();
                $wishlist->user_id = Auth::user()->id;
                $wishlist->w_product_id = $data['product_id'];
                $wishlist->save();
                return response()->json(['status' => true, 'action' => 'add']);
            } else {
                // Remove product from wishlist
                Wishlist::where(['user_id' => Auth::user()->id, 'w_product_id' => $data['product_id']])->delete();
                return response()->json(['status' => true, 'action' => 'remove']);
            }
        }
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
    public function vendorDetails($id)
    {
        $d_id = decrypt($id);
        $vendor = User::find($d_id);

        $query = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])
            ->where('vendor_id', $vendor->id);

        // Check if a sorting parameter is provided
        if (request()->has('sort')) {
            switch (request('sort')) {
                case 'popularity':
                    $query->orderBy('popular_products', 'desc');
                    break;
                case 'latest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'price_asc':
                    $query->orderBy('product_regular_price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('product_regular_price', 'desc');
                    break;
                // Add additional cases for other sorting options
            }
        }

        $totalProducts = $query->count(); // Count the total number of products

        $data['products'] = $query->paginate(15);
        return view("front.vendorDetails", $data, compact('vendor', 'totalProducts'));
    }

    public function vendorReview($id)
    {
        $d_id = decrypt($id);
        $vendor = User::find($d_id);

        $query = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])
            ->where('vendor_id', $vendor->id);

        // Check if a sorting parameter is provided
        if (request()->has('sort')) {
            switch (request('sort')) {
                case 'popularity':
                    $query->orderBy('popular_products', 'desc');
                    break;
                case 'latest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'price_asc':
                    $query->orderBy('product_regular_price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('product_regular_price', 'desc');
                    break;
                // Add additional cases for other sorting options
            }
        }

        $totalProducts = $query->count(); // Count the total number of products

        $data['products'] = $query->paginate(15);

        //rating display
        $data['ratings'] = VendoRating::with('users')
            ->where('vendor_id', $d_id)->orderBy('id', 'DESC')
            ->limit(6)->get();

        //All-rating display with modal
        $data['AllRatings'] = VendoRating::with('users')
            ->where('vendor_id', $d_id)->orderBy('id', 'DESC')
            ->get();
        //get avarage rating of product

        $ratingSum = VendoRating::where('vendor_id', $d_id)->sum('rating');
        $ratingCount = VendoRating::where('vendor_id', $d_id)->count();

        if ($ratingCount > 0) {
            $avarageRating = round($ratingSum / $ratingCount, 2);
            $avarageStarRating = round($ratingSum / $ratingCount);
        } else {
            $avarageRating = 0;
            $avarageStarRating = 0;
        }

        return view("front.vendorReview", $data, compact('vendor', 'totalProducts', 'avarageStarRating', 'avarageRating', 'ratingCount'));
    }


    public function allVendors(Request $request)
    {
        $categories = Category::orderBy('id', 'desc')->get();

        $query = User::orderByDesc('platinum_vendor')
            ->orderByDesc('verified_vendor')
            ->orderBy('id', 'desc')
            ->when($request->sort === 'platinum', function ($query) {
                $query->where('platinum_vendor', 1);
            })
            ->when($request->sort === 'verified', function ($query) {
                $query->where('verified_vendor', 1);
            })
            ->where('role_as', 'vendor');

        // Check if supplierFilter is set in the request
        if ($request->filled('supplierFilter')) {
            $query->whereIn('id', $request->input('supplierFilter'));
        }

        $vendorsCount = $query->count();
        $vendors = $query->paginate(12);
        $supplier = User::where('role_as', 'vendor')->orderBy('id', 'desc')->get();

        return view('front.vendors')
            ->with('vendors', $vendors)
            ->with('vendorsCount', $vendorsCount)
            ->with('categories', $categories)
            ->with('supplier', $supplier);
    }


    public function vendorsByCategory(Request $request, $categoryId)
    {
        $d_id = decrypt($categoryId);
        $supplier = User::where('role_as', '=', 'vendor')->orderBy('id', 'desc')->get();
        $categories = Category::orderBy('id', 'desc')->get();

        $sort = $request->query('sort', 'default'); // default can be a placeholder for no specific sorting

        $vendorsQuery = User::join('products', 'users.id', '=', 'products.vendor_id')
            ->where('products.category_id', $d_id);

        if ($sort === 'platinum') {
            $vendorsQuery->where('users.platinum_vendor', 1);
        } elseif ($sort === 'verified') {
            $vendorsQuery->where('users.verified_vendor', 1);
        }

        // Specify the columns by which the results should be distinct
        $vendorsQuery->select('users.*')->distinct();

        $perPage = 12; // Adjust this based on your needs

        // Paginate the results
        $vendors = $vendorsQuery->orderBy('users.id', 'desc')->paginate($perPage);
        $vendorsCount = $vendors->count();
        return view('front.vendors', compact('vendors', 'categories', 'supplier', 'vendorsCount'));
    }



    public function fetch_all_product(Request $request)
    {

        $products = DB::table('products')
            ->join('categories', 'products.category_id', 'categories.id')
            ->join('parent_sub_categories', 'products.sub_category_id', 'parent_sub_categories.id')
            ->join('users', 'products.vendor_id', 'users.id')
            ->select('categories.*', 'parent_sub_categories.sub_cat_name', 'users.*', 'products.*')
            ->paginate(9);


        //       $category_id = Crypt::decryptString($id);

        //        $category = Category::where('id',$id)->first();

        //         $data['sliders'] = Slider::all();
        if ($request->get('sort') == 'price_asc') {
            $products = Product::orderBy('product_regular_price', 'asc')
                ->paginate(9);

        } elseif ($request->get('brandFilter')) {
            $checked = $_GET['brandFilter'];

            $products = Product::whereIn('vendor_id', $checked)
                ->paginate(9);

            //               //filter with name
//               $singleBrand = Brand::where('brand_name',$checked)->get();
//               $brandId = [];
//
//               foreach ($singleBrand as $eachbrand)
//               {
//                    array_push($brandId,$eachbrand->id );
//               }
//               //End filter with name


        } elseif ($request->get('sort') == 'price_desc') {
            $products = Product::orderBy('product_regular_price', 'desc')
                ->paginate(9);
        } elseif ($request->get('sort') == 'latest') {
            $products = Product::orderBy('created_at', 'desc')
                ->paginate(9);
        } elseif ($request->min_price && $request->max_price) {
            $min_price = $request->min_price;
            $max_price = $request->max_price;
            $products = Product::whereBetween('product_regular_price', [$min_price, $max_price])
                ->orderBy('product_regular_price', 'ASC')->paginate(9);
        } else {
            $products = DB::table('products')
                ->join('categories', 'products.category_id', 'categories.id')
                ->join('parent_sub_categories', 'products.sub_category_id', 'parent_sub_categories.id')
                ->join('users', 'products.vendor_id', 'users.id')
                ->select('categories.*', 'parent_sub_categories.*', 'users.name', 'products.*')
                ->paginate(9);
        }
        //        $products = $products->paginate(12);
//             $categories = Category::where('types','=','product')->orderBy('id', 'desc')->get();
//             $services = Category::where('types','=','service')->orderBy('id', 'desc')->get();
        $brand = User::where('role_as', '=', 'vendor')->orderBy('id', 'desc')->get();
        $categories = Category::orderBy('id', 'desc')->get();
        return view('front.product', compact('products', 'categories'))->with('brand', $brand);

    }

    public function fetch_category_product(Request $request, $categoryName)
    {

        // Convert hyphens back to spaces
        $originalCategoryName = str_replace('-', ' ', $categoryName);

        // Fetch the category by name
        $category = Category::where('category_name', $originalCategoryName)->first();

        //       $category_id = Crypt::decryptString($id);

        //    $category = Category::where('id',decrypt($id))->first();

        if ($request->get('sort') == 'price_asc') {
            $products = Product::where('category_id', $category->id)
                ->orderBy('product_regular_price', 'asc')->paginate(9);

        } elseif ($request->get('brandFilter')) {
            $checked = $_GET['brandFilter'];

            $products = Product::whereIn('vendor_id', $checked)->paginate(9);

            //               //filter with name
//               $singleBrand = Brand::where('brand_name',$checked)->get();
//               $brandId = [];
//
//               foreach ($singleBrand as $eachbrand)
//               {
//                    array_push($brandId,$eachbrand->id );
//               }
//               //End filter with name


        } elseif ($request->get('sort') == 'price_desc') {
            $products = Product::where('category_id', $category->id)
                ->orderBy('product_regular_price', 'desc')->paginate(9);
        } elseif ($request->get('sort') == 'latest') {
            $products = Product::where('category_id', $category->id)
                ->orderBy('created_at', 'desc')->paginate(9);
        } elseif ($request->min_price && $request->max_price) {
            $min_price = $request->min_price;
            $max_price = $request->max_price;
            $products = Product::where('category_id', $category->id)->whereBetween('product_regular_price', [$min_price, $max_price])
                ->orderBy('product_regular_price', 'ASC')->paginate(9);
        } else {
            $products = DB::table('products')
                ->join('categories', 'products.category_id', 'categories.id')
                ->join('parent_sub_categories', 'products.sub_category_id', 'parent_sub_categories.id')
                ->join('users', 'products.vendor_id', 'users.id')
                ->select('categories.*', 'parent_sub_categories.*', 'users.name', 'products.*')
                ->where('products.category_id', $category->id)
                ->paginate(9);

        }
        //    $products = $products->paginate(12);
//            $categories = Category::where('types','=','product')->orderBy('id', 'desc')->get();
        $categories = Category::orderBy('id', 'desc')->get();
        $brand = User::where('role_as', '=', 'vendor')->orderBy('id', 'desc')->get();
        return view('front.product', compact('products', 'categories'))->with('brand', $brand);

    }


    public function fetch_sub_category_product(Request $request, $categoryName, $subCategoryName)
    {
        //       $category_id = Crypt::decryptString($id);

        // Fetch the category by name
        $category = Category::where('category_name', str_replace('-', ' ', $categoryName))->first();

        // Fetch the sub-category by name
        $subCategory = ParentSubCategory::where('sub_cat_name', str_replace('-', ' ', $subCategoryName))
            ->where('parent_category_id', $category->id)->first();


        if ($request->get('sort') == 'price_asc') {
            $products = Product::where('sub_category_id', $category->id)
                ->orderBy('product_regular_price', 'asc')->paginate(9);

        } elseif ($request->get('brandFilter')) {
            $checked = $_GET['brandFilter'];

            $products = Product::whereIn('vendor_id', $checked)->paginate(9);

        } elseif ($request->get('sort') == 'price_desc') {
            $products = Product::where('sub_category_id', $category->id)
                ->orderBy('product_regular_price', 'desc')->paginate(9);
        } elseif ($request->get('sort') == 'latest') {
            $products = Product::where('sub_category_id', $category->id)
                ->orderBy('created_at', 'desc')->paginate(9);
        } elseif ($request->min_price && $request->max_price) {
            $min_price = $request->min_price;
            $max_price = $request->max_price;
            $products = Product::where('sub_category_id', $category->id)->whereBetween('product_regular_price', [$min_price, $max_price])
                ->orderBy('product_regular_price', 'ASC')->paginate(9);
        } else {
            $products = DB::table('products')
                ->join('categories', 'products.category_id', 'categories.id')
                ->join('parent_sub_categories', 'products.sub_category_id', 'parent_sub_categories.id')
                ->join('users', 'products.vendor_id', 'users.id')
                ->select('categories.*', 'parent_sub_categories.*', 'users.name', 'products.*')
                ->where('products.sub_category_id', $subCategory->id)
                ->paginate(9);

        }

        //    $products = $products->paginate(12);
        //            $categories = Category::where('types','=','product')->orderBy('id', 'desc')->get();
        $categories = Category::orderBy('id', 'desc')->get();
        $brand = User::where('role_as', '=', 'vendor')->orderBy('id', 'desc')->get();
        return view('front.product', compact('products', 'categories'))->with('brand', $brand);

    }

    public function search(Request $request)
    {

        $append = [];

        //        $products = Product::where('product_name', 'LIKE','%'.$searchingData.'%');
        $products = Product::orderBy('id', 'desc');

        if ($request->product_search != null) {
            $products = $products->where(function ($query) use ($request) {
                return $query->where('product_name', 'like', '%' . $request->product_search . '%');
            });
            $append['product_search'] = $request->product_search;
        }
        //       $searchingData = $request->input('product_search');
        $products = $products->paginate(9)->appends($append);
        //        echo "<pre>";print_r($data);die;
        $categories = Category::orderBy('id', 'desc')->get();
        // $services = Category::where('types','=','service')->orderBy('id', 'desc')->get();
        $brand = User::where('role_as', '=', 'vendor')->orderBy('id', 'desc')->get();
        return view('front.product', compact('products', 'categories', 'brand'));
        //        return view('front.product_search.view')->with('products',$products);
    }

    public function orderRequest()
    {
        $data['orderRequests'] = OrderRequest::with(['category', 'subCategory', 'user', 'products'])
            ->where('customer_id', auth()->user()->id)->get();
        return view('front.customer.orderRequest', $data);
    }


    public function seeInvoice($id)
    {
        $d_id = decrypt($id);

        $invoices = OrderRequest::with(['category', 'subCategory', 'user', 'products'])
            ->where('customer_id', auth()->user()->id)->where('id', $d_id)->first();

        $eachProductPrices = json_decode($invoices->each_product_price, true);

        return view('front.customer.invoice', compact('invoices', 'eachProductPrices'));
    }

    public function invoicePrint($id)
    {
        $d_id = decrypt($id);
        $data['invoices'] = Order::with('customer')->where('id', $d_id)->first();
        return view('front.customer.invoicePrint', $data);
    }

    public function payNow($id)
    {
        $d_id = decrypt($id);

        $orderRequest = OrderRequest::with('products')->find($d_id);
        $vendorPercentage = BrandCommission::where('vendor_id', $orderRequest->vendor_id)->first();
        $jsonString = $orderRequest->total_product_quantity;
        $quantityArray = json_decode($jsonString, true);

        // Summing up the values
        $totalQuantity = array_sum($quantityArray);

        $order = new Order();
        $order->order_id = 'O-' . time();
        $order->order_request_id = $d_id;
        $order->category_id = $orderRequest->category_id;
        $order->sub_category_id = $orderRequest->sub_category_id; // Assuming the sub_category_id is available in $orderRequest
        $order->product_id = $orderRequest->product_id; // Assuming the product_id is available in $orderRequest
        $order->vendor_id = $orderRequest->vendor_id; // Assuming the vendor_id is available in $orderRequest
        $order->customer_id = $orderRequest->customer_id; // Assuming the customer_id is available in $orderRequest
        $order->attribute_id = $orderRequest->attribute_id; // Assuming the attribute_id is available in $orderRequest
        $order->price_range_id = $orderRequest->price_range_id; // Assuming the price_range_id is available in $orderRequest
        $order->product_name = $orderRequest->product_name; // Assuming the product_name is available in $orderRequest
        $order->pro_code = $orderRequest->pro_code; // Assuming the pro_code is available in $orderRequest
        $order->pro_sku = $orderRequest->pro_sku; // Assuming the pro_sku is available in $orderRequest
        $order->shipping_country = $orderRequest->shipping_country; // Assuming the shipping_country is available in $orderRequest
        $order->shipping_negotiate_amount = $orderRequest->shipping_negotiate_amount; // Assuming the shipping_negotiate_amount is available in $orderRequest
        $order->total_product_quantity = $orderRequest->total_product_quantity; // Assuming the total_product_quantity is available in $orderRequest
        $order->each_product_price = $orderRequest->each_product_price; // Assuming the each_product_price is available in $orderRequest
        $order->total_product_price = $orderRequest->total_product_price + $order->shipping_negotiate_amount; // Assuming the total_product_price is available in $orderRequest
        if (isset($vendorPercentage)) {
            $order->bran_commission_percentage = $vendorPercentage->percentage;
            $order->vendor_profit = $orderRequest->total_product_price * $vendorPercentage->percentage / 100;

        } else {
            $order->bran_commission_percentage = 0;
            $order->vendor_profit = 0;

        }
        $order->status = 'pending'; // You may set the status to the desired default value
        $order->save();

        // Set your Stripe API key
        Stripe::setApiKey(config('services.stripe.secret'));
        $encryptedOrderId = encrypt($order->id); // Encrypt the order ID

        $totalProductQuantity = $orderRequest->total_product_quantity;
        $eachProductPrice = $orderRequest->each_product_price;

        $totalQuantityArray = json_decode($totalProductQuantity, true);
        $eachPriceArray = json_decode($eachProductPrice, true);
        $customIdentifiers = array_filter($totalQuantityArray, 'is_string');
        $lineItems = [];


        if (is_array(json_decode($order->product_name))) {

            foreach ($totalQuantityArray as $productId => $quantity) {
                // If product ID is null, use the product name as the key
                // $key = $productId ? $productId : $orderRequest->product_name;
                // Assuming product IDs are integers, change this as needed
                $price = $eachPriceArray[$productId] ?? 'N/A';

                // Get the product by ID
                $product = \App\Models\Product::find($productId);

                // Check if the product exists
                $productName = $product ? $product->product_name : 'N/A';

                // Check if it's a custom identifier and fetch its data
                if (is_string($productId) && array_key_exists($productId, $customIdentifiers)) {
                    $productName = $productId;
                }

                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $productName,
                        ],
                        'unit_amount' => $eachPriceArray[$productId] * 100, // Amount in cents
                    ],
                    'quantity' => $quantity,
                ];
            }

        } else {

            foreach ($totalQuantityArray as $attributeId => $quantity) {
                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $orderRequest->products->product_name,
                        ],
                        'unit_amount' => $eachPriceArray[$attributeId] * 100, // Amount in cents
                    ],
                    'quantity' => $quantity,
                ];
            }

        }

        // Continuing from the previous snippet
        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'shipping_address_collection' => ['allowed_countries' => ['US', 'CA']],
            'shipping_options' => [
                [
                    'shipping_rate_data' => [
                        'type' => 'fixed_amount',
                        'fixed_amount' => ['amount' => $order->shipping_negotiate_amount * 100, 'currency' => 'usd'], // Amount in cents
                        'display_name' => 'Cost of shipping',
                    ],
                ],
            ],
            'metadata' => [
                'order_id' => $order->order_id,
            ],
            'payment_intent_data' => [
                'metadata' => [
                    'order_id' => $order->order_id,
                ]
            ],
            'mode' => 'payment',
            'success_url' => route('success', ['order' => $encryptedOrderId]), // Replace with your success URL
            // 'cancel_url' => route('checkout'), // Replace with your cancel URL
        ]);

        // Redirect the user to the Stripe checkout page
        return redirect()->away($session->url);
    }

    public function success(Request $request, $encryptedOrderId)
    {
        $d_id = decrypt($encryptedOrderId);

        // Find the order by ID
        $order = Order::find($d_id);

        // Check if the order exists
        if ($order) {
            // Update the order status to 'Paid'
            $order->status = 'Paid';
            $order->order_date = date('d/m/Y');
            $order->order_month = date('F');
            $order->order_year = date('Y');
            $order->save();

            // Update the corresponding order_request status to 'Paid'
            $orderRequest = OrderRequest::find($order->order_request_id);
            if ($orderRequest) {
                $orderRequest->status = 'Paid';
                $orderRequest->save();
            }

            if (is_array(json_decode($order->product_name))) {
                // Decrement quantities based on the order data
                $totalProductQuantity = json_decode($order->total_product_quantity, true);

                foreach ($totalProductQuantity as $productId => $quantity) {
                    // Update the product or attribute table based on the product ID
                    $product = Product::find($productId);

                    if ($product) {
                        // Update the product table
                        $product->stock -= $quantity;
                        $product->save();
                    }
                }
            } else {
                // Decrement quantities based on the order data
                $totalProductQuantity = json_decode($order->total_product_quantity, true);

                foreach ($totalProductQuantity as $attributeId => $quantity) {
                    if ($attributeId !== 'undefined') {
                        // Update the attribute table
                        $attribute = Attributes::find($attributeId);
                        if ($attribute) {
                            $attribute->attributes_stock -= $quantity;
                            $attribute->save();
                        }
                    } else {
                        // Update the product table
                        $product = Product::find($order->product_id);
                        if ($product) {
                            $product->stock -= $quantity;
                            $product->save();
                        }
                    }
                }
            }

            $vendor_profit = new VendorProfit();
            $vendor_profit->vendor_id = $order->vendor_id;
            $vendor_profit->order_id = $order->id;
            // Calculate the adjusted profit amount
            $adjusted_profit_amount = $order->total_product_price - $order->shipping_negotiate_amount - $order->vendor_profit;
            // Add the adjusted profit amount to the shipping_negotiate_amount
            $vendor_profit->profit_amount = $order->shipping_negotiate_amount + $adjusted_profit_amount;
            $vendor_profit->save();

            Session::put('order_id', $order->order_id);
            Session::put('status', $order->status);
            Session::put('date', date('d/m/Y'));
            Session::put('grand_total', $order['total_product_price']);
            Session::put('payment_method', 'Card');

            // Get the customer and vendor details
            $customer = User::find($order->customer_id);
            $vendor = User::find($order->vendor_id);

            // Send email to the customer
            Mail::to($customer->email)->send(new OrderNotification($order));

            // Send email to the vendor/seller
            Mail::to($vendor->email)->send(new OrderNotificationVendor($order));

            // Return the success view
            return view('front.success');
        } else {
            // Handle the case when the order does not exist
            // Redirect or show an error message
        }
    }


    public function orders()
    {
        $data['orders'] = Order::with(['category', 'subCategory', 'customer', 'products'])
            ->where('status', 'Paid')
            ->where('customer_id', auth()->user()->id)->get();
        return view('front.customer.userOrder', $data);
    }

    public function seeDetails($id)
    {
        $d_id = decrypt($id);

        $invoices = Order::with(['category', 'subCategory', 'customer', 'products'])
            ->where('customer_id', auth()->user()->id)->where('id', $d_id)->first();

        $eachProductPrices = json_decode($invoices->each_product_price, true);

        return view('front.customer.orderDetails', compact('invoices', 'eachProductPrices'));
    }

    public function rfq()
    {
        return view('front.customer.myAccount');
    }

    public function rfq_index()
    {
        // Retrieve all RFQs from the database
        $rfqs = Rfq::where('customer_id', auth()->user()->id)->get();

        // Pass the RFQs to the view
        return view('front.customer.userRfq', compact('rfqs'));
    }

    public function rfq_store(Request $request)
    {
        // dd($request);
        // Validate the form data
        $request->validate([
            'product_name_rfq' => 'required',
            'product_form_rfq' => 'required', // Adjust validation rules as needed
            'product_quantity_rfq' => 'required|integer',
            'product_description_rfq' => 'required',
            'product_file_rfq' => 'file|max:10000|mimes:jpg,jpeg,png,webp,svg,pdf,docx,doc,xlsx,xls',
        ]);

        // Create a new Rfq model instance and save to the database
        $rfq = new Rfq();
        $rfq->customer_id = auth()->id(); // Assuming you have authentication and a customer_id column
        $rfq->product_name_rfq = $request->input('product_name_rfq');
        $rfq->product_form_rfq = $request->input('product_form_rfq');
        $rfq->product_quantity_rfq = $request->input('product_quantity_rfq');
        $rfq->product_description_rfq = $request->input('product_description_rfq');

        // Handle file upload
        if ($request->hasFile('product_file_rfq')) {
            $path = 'images/rfq/';
            $file = $request->file('product_file_rfq');
            $file_name = rand(0000, 9999) . '-' . $file->getFilename() . '.' . $file->getClientOriginalExtension();
            $file->move($path, $file_name);
            $rfq->product_file_rfq = $file_name;
        }
        $rfq->save();

        // Send email to all vendors
        $vendors = User::where('role_as', 'vendor')->get();
        foreach ($vendors as $vendor) {
            Mail::to($vendor->email)->send(new RfqSellerNotification($rfq));
        }

        Toastr::success('RFQ Submitted successfully', 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('front.rfq');
    }

    public function rfq_edit($rfq)
    {
        $d_id = decrypt($rfq);
        $rfq = Rfq::where('id', $d_id)->first();
        return view('front.customer.rfqEdit', compact('rfq'));
    }

    public function rfq_update(Request $request, $id)
    {
        $d_id = decrypt($id);
        $rfq = Rfq::findOrFail($d_id);

        $request->validate([
            'product_name_rfq' => 'required',
            'product_form_rfq' => 'required|string|in:Piece,Pair,Set,Bundle,Box,Kit,Case,Dozen,Pack,Carton,Batch,Barrel,Gallon,Ream,Roll,Case pack,Pallet,Hundredweight',
            'product_quantity_rfq' => 'required|numeric',
            'product_description_rfq' => 'required',
            'product_file_rfq' => 'nullable|mimes:jpeg,jpg,png,pdf,docx,doc,xlsx,xls|max:10240', // Adjust max file size as needed
        ]);

        // Update RFQ details
        $rfq->customer_id = auth()->id(); // Assuming you have authentication and a customer_id column
        $rfq->product_name_rfq = $request->input('product_name_rfq');
        $rfq->product_form_rfq = $request->input('product_form_rfq');
        $rfq->product_quantity_rfq = $request->input('product_quantity_rfq');
        $rfq->product_description_rfq = $request->input('product_description_rfq');

        // Handle file upload
        if ($request->hasFile('product_file_rfq')) {
            $path = 'images/rfq/';
            $file = $request->file('product_file_rfq');
            $file_name = rand(0000, 9999) . '-' . $file->getFilename() . '.' . $file->getClientOriginalExtension();
            $file->move($path, $file_name);

            if ($rfq->product_file_rfq != null && file_exists($rfq->product_file_rfq)) {
                unlink($rfq->product_file_rfq);
            }

            $rfq->product_file_rfq = $file_name;
        }
        $rfq->save();
        Toastr::success('RFQ Updated successfully', 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('front.rfq');
    }

    public function rfq_destroy($id)
    {
        $d_id = decrypt($id);
        $rfq = Rfq::findOrFail($d_id);
        if ($rfq->product_file_rfq != null && file_exists($rfq->product_file_rfq)) {
            unlink($rfq->product_file_rfq);
        }
        Rfq::destroy($d_id);

        return redirect()->route('front.rfq')->with('success', 'RFQ deleted successfully');
    }

    public function rfq_bid_list($id)
    {
        $d_id = decrypt($id);
        $data['bids'] = BidRfq::with('rfq', 'customer', 'vendor', 'product')->where('rfq_id', $d_id)->paginate(8);
        return view('front.customer.bidList', $data);
    }


    public function editAccount($id)
    {
        $cus_id = decrypt($id);
        $data['userId'] = User::where('id', $cus_id)->first();
        return view('front.customer.myAccount', $data);
    }

    public function updateAccount(Request $request, $id)
    {
        if (auth()->user()->demo_id == 1) {
            Toastr::error('Demo account are not change anything!', 'error', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        } else {
            $d_id = decrypt($id);
            $request->validate([
                'username' => 'required|max:20',
                'email' => 'required|unique:users,email,' . $d_id,
                'mobile' => 'required|unique:users,mobile,' . $d_id,
            ]);

            $data = User::find($d_id);
            $data->name = $request->username;
            $data->mobile = $request->mobile;
            $data->email = $request->email;

            $db_pass = auth()->user()->password;
            $old_pass = $request->cur_password;
            $new_pass = $request->new_password;
            $confirm_pass = $request->conf_password;
            if (Hash::check($old_pass, $db_pass)) {
                if ($new_pass == $confirm_pass) {
                    $data->update([
                        'password' => Hash::make($request->new_password)
                    ]);
                    auth()->logout();
                    return redirect()->route('login');
                } else {
                    Toastr::error('New password and confirm password does not match', 'error', ["positionClass" => "toast-top-right"]);
                    return redirect()->back();
                }

            } else {
                Toastr::error('Old password not match', 'error', ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }
            $data->save();
            Toastr::success('Information updated successfully', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function footerContent($id)
    {
        $d_id = decrypt($id);
        $data['content'] = FooterContent::where('child_footer_id', $d_id)->first();
        // $data['paragraphs'] = $data['content']->content;
        // if (!empty($data['content'])) {
        //     $content = $data['content']->content;
        //     $paragraphs = str_split($content, 1097);
        //     $data['paragraphs'] = $paragraphs;
        // }
        return view('front.footerContent', $data);
    }

    public function contactPage()
    {
        return view('front.contactUs');
    }

    public function contactStore(Request $request)
    {

        $request->validate([
            'g-recaptcha-response' => 'required|captcha',
        ]);

        $message = $request->message;
        $contactCustomer = new ContactUs();
        $contactCustomer->customer_name = $request->name;
        $contactCustomer->customer_email = $request->email;
        $contactCustomer->description = $request->message;
        $contactCustomer->save();
        Mail::to('kraftyeeecommerce@gmail.com')->send(new ReceiveContactInfo($message));
        session()->flash('success', 'Message Send Successfully');
        //  Toastr::success('Message sent successfully', 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }

}
