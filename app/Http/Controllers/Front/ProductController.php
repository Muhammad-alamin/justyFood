<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cupon;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\ChildSubCategory;
use App\Models\ParentSubCategory;
use App\Models\ZipCoordinate;
use App\Models\Category;
use App\Models\Product;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Session;



class ProductController extends Controller
{
    public function search(Request $request)
    {
        // Initialize the query
        $query = Product::query();

        // Exclude products with product_quantity = 0 and product_status = 'Inactive'
        $query->where(function ($q) {
            $q->where('product_quantity', '>', 0)
                ->orWhereNull('product_quantity');
        })->where('product_status', '!=', 'Inactive');

        // Filter by category if a specific category is selected
        if ($request->filled('category_id') && $request->category_id != '0') {
            $query->where('category_id', $request->category_id);
        }

        // Filter by sub-category
        if ($request->filled('subcategory_id')) {
            $query->where('sub_cat_id', $request->subcategory_id);
        }

        // Filter by child sub-category
        if ($request->filled('child_subcategory_id')) {
            $query->where('child_sub_cat_id', $request->child_subcategory_id);
        }

        // Other filters (order-by, search input, location, etc.)
        if ($request->filled('order_by')) {
            if ($request->order_by == '1') {
                $query->orderBy('created_at', 'desc'); // Latest products
            } elseif ($request->order_by == '5') {
                $query->orderBy('product_name', 'asc'); // Alphabetical order (A-Z)
            }
        }

        if ($request->filled('search_input')) {
            $searchInput = $request->search_input;
            $query->where(function ($q) use ($searchInput) {
                $q->where('product_name', 'LIKE', "%$searchInput%")
                    ->orWhere('product_description', 'LIKE', "%$searchInput%");
            });
        }

        // Filter by location (whole town or specific zipcode)
        if ($request->filled('distance') && $request->distance === 'whole_town' && $request->filled('location_name')) {
            $location_name = $request->location_name;

            // Fetch the city name associated with the zipcode
            $city = ZipCoordinate::where('name', $location_name)->first();
            if ($city) {
                // Filter all products within the same city
                $query->whereHas('zipCoordinate', function ($query) use ($location_name) {
                    $query->where('name', $location_name);
                });
            }
        } elseif ($request->filled('distance') && $request->filled('location_zipcode')) {
            // Apply distance filter if not "whole town"
            $distance = $request->distance;
            $location = ZipCoordinate::where('zipcode', $request->location_zipcode)->first();

            if ($location) {
                // Using Haversine Formula for distance calculation
                $query->selectRaw("products.*,
                (6371 * acos(
                    cos(radians(?)) * cos(radians(zip_coordinates.lat)) *
                    cos(radians(zip_coordinates.lon) - radians(?)) +
                    sin(radians(?)) * sin(radians(zip_coordinates.lat))
                )) AS distance", [$location->lat, $location->lon, $location->lat])
                    ->join('zip_coordinates', 'products.zip_coordinate_id', '=', 'zip_coordinates.id')
                    ->having('distance', '<=', $distance);
            }
        } elseif ($request->filled('location_name')) {
            $location_name = $request->location_name;

            // Filter by location (zipcode) without distance
            $query->whereHas('zipCoordinate', function ($query) use ($location_name) {
                $query->where('name', $location_name);
            });
        }

        // Reset filters if location_name is not provided
        if (!$request->filled('location_name')) {
            $query->withoutGlobalScope('zipCoordinate'); // Reset location-related filters
        }

        // Execute the query to get the products
        $products = $query->paginate(8)->appends($request->except('page')); // Append all query parameters except 'page'


        // For AJAX request, return the results
        if ($request->ajax()) {
            $queryParams = http_build_query($request->except(['_token']));
            $redirectUrl = url('/product/search') . '?' . $queryParams;

            return response()->json(['redirect' => $redirectUrl]);
        }

        // Calculate total product count
        $totalProductsCount = Product::where(function ($q) {
            $q->where('product_quantity', '>', 0)
                ->orWhereNull('product_quantity');
        })->where('product_status', '!=', 'Inactive')->count();

        // Get category-wise product count
        $categories = Category::withCount([
            'products as products_count' => function ($q) {
                $q->where(function ($q) {
                    $q->where('product_quantity', '>', 0)
                        ->orWhereNull('product_quantity');
                })->where('product_status', '!=', 'Inactive');
            }
        ])->get();

        // Non-AJAX request fallback
        return view('front.product', [
            'products' => $products,
            'categories' => $categories, // Pass filtered categories with count
            'subCategories' => ParentSubCategory::all(),
            'childSubCategories' => ChildSubCategory::all(),
            'totalProductsCount' => $totalProductsCount, // Pass total count here
            'request' => $request, // Pass the request object
        ]);
    }



    public function productDetails(Request $request, $id)
{
    // Decrypt product ID
    $d_id = decrypt($id);

    // Fetch product details
    $product = Product::with('vendor', 'category')
        ->where('id', $d_id)
        ->where('product_status', 'Active')
        ->firstOrFail();

    // Fetch ratings for the product
    $ratings = Rating::where('product_id', $d_id)
        ->where('rating_status', 'Active')
        ->get();

    // Calculate average rating and count
    $averageRating = $ratings->avg('rating') ?? 0;
    $totalRatings = $ratings->count();
    $totalReviews = $ratings->whereNotNull('review')->count();

    // Calculate rating breakdown
    $ratingBreakdown = [];
    for ($i = 1; $i <= 5; $i++) {
        $count = $ratings->where('rating', $i)->count();
        $ratingBreakdown[$i] = $totalRatings > 0 ? ($count / $totalRatings) * 100 : 0;
    }

    // Fetch related products
    $relatedProducts = Product::with([
        'ratings' => function ($query) {
            $query->where('rating_status', 'Active');
        }
    ])
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $d_id)
        ->where('product_status', 'Active')
        ->has('ratings') // Fetch only related products with ratings
        ->take(4)
        ->get();

    // Add average rating and review count to each product
    foreach ($relatedProducts as $relatedProduct) {
        $relatedRatings = $relatedProduct->ratings;

        if ($relatedRatings->isNotEmpty()) {
            $relatedProduct->average_rating = $relatedRatings->avg('rating');
            $relatedProduct->reviews_count = $relatedRatings->whereNotNull('review')->count();
        } else {
            $relatedProduct->average_rating = 0;
            $relatedProduct->reviews_count = 0;
        }
    }
        //get todays date for expire_date
        $today = Carbon::now()->format('Y-m-d');

        // Check for a valid coupon for this product that hasn't been shown
        $coupon = Cupon::where('coupon_product_id', $product->id)
            ->where('status', 1)
            ->whereDate(DB::raw("STR_TO_DATE(expiry_date, '%d-%m-%Y')"), '>=', $today)
            ->first();

        // Store coupon in session if it exists and has not been shown
        if ($coupon && !Session::has('coupon_shown_' . $coupon->id)) {
            Session::put('product_coupon', $coupon);
        }
        if (Session::has('product_coupon')) {
            $coupon = Session::get('product_coupon');
        }

    // Return data to the view
    return view('front.productDetails', compact('product', 'ratings', 'averageRating', 'totalRatings', 'totalReviews', 'ratingBreakdown', 'relatedProducts','coupon'));
}
}
