<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ChildSubCategory;
use App\Models\ParentSubCategory;
use App\Models\Product;
use App\Models\User;
use DB;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index()
    {
        // Fetching products along with their category information
        $products = Product::with('category') // Assuming a relationship is defined in the Product model
            ->where('product_approval', 'Approved')
            ->where('vendor_id', auth()->user()->id) // Only fetch approved products
            ->orderBy('id', 'DESC') // Latest first
            ->get();

        return view('front.dashboard.listing.index', compact('products'));
    }

    public function create()
    {
        $vendorId = auth()->id(); // Replace with the actual method to get the vendor's ID
        $data['categories'] = Category::all();
        $data['users'] = User::all();
        $data['brands'] = Brand::all();
        return view('front.dashboard.listing.create', $data);
    }


    public function edit($id)
    {
        // Decrypt the product ID
        $productId = decrypt($id);

        // Find the product by ID
        $product = Product::findOrFail($productId);

        // Get all categories and subcategories for the select options
        $categories = Category::all();
        $subcategories = ParentSubCategory::all();
        $childSubcategories = ChildSubCategory::all();

        // Return the edit view with the product, categories, and subcategories
        return view('front.dashboard.listing.edit', compact('product', 'categories', 'subcategories', 'childSubcategories'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Ensure the user is authenticated (vendor)
        $vendorId = auth()->id();

        // Validate the request inputs
        $request->validate([
            'product_name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'product_code' => 'required|string|max:255',
            'product_quantity' => 'required|integer',
            'product_status' => 'required|string|in:Active,Inactive',
            'pickup_start_time' => 'required|date_format:H:i',
            'pickup_end_time' => 'required|date_format:H:i',
            'product_expires' => 'nullable|date|after:today',
            'product_description' => 'nullable|string',
            'thumbnail_image' => 'nullable|mimes:jpeg,png,webp|max:2048',
            'gallery_images' => 'nullable',
            'zipcode' => 'required|string|max:10',
            'location_name' => 'required|string',
        ]);

        // Prepare the product data
        $data = [
            'vendor_id' => $vendorId,
            'product_name' => $request->product_name,
            'category_id' => $request->category_id,
            'sub_cat_id' => $request->parent_sub_cat,
            'child_sub_cat_id' => $request->child_sub_cat,
            'product_code' => $request->product_code,
            'product_quantity' => $request->product_quantity,
            'product_status' => $request->product_status,
            'pickup_start_time' => $request->pickup_start_time,
            'pickup_end_time' => $request->pickup_end_time,
            'product_expires' => $request->product_expires,
            'product_description' => $request->product_description,
            'created_at' => now(),
            'updated_at' => now(),
            'product_approval' => 'Approved', // Assuming auto approval
        ];

        // Handle file upload for thumbnail image
        if ($request->hasFile('thumbnail_image')) {
            $path = 'images/products/';
            $img = $request->file('thumbnail_image');
            $file_name = rand(1000, 9999) . '-' . $img->getClientOriginalName();
            $img->move(public_path($path), $file_name);
            $data['product_thumbnail_image'] = $file_name;
        }

        if ($request->hasFile('gallery_images')) {
            $galleryImages = $request->file('gallery_images');
            $imagePaths = []; // Store the image paths for database

            foreach ($galleryImages as $image) {
                // Ensure the image is valid
                if ($image->isValid()) {
                    $path = 'images/products/';
                    $file_name = rand(1000, 9999) . '-' . $image->getClientOriginalName();

                    // Move the image to the public directory
                    $image->move(public_path($path), $file_name);

                    // Add the image name to the array
                    $imagePaths[] = $file_name;
                }
            }

            // Encode the array of image names into JSON
            if (count($imagePaths) > 0) {
                $data['product_image'] = json_encode($imagePaths);
            }
        }


        // Find the location based on the zipcode
        $zipDetails = DB::table('zip_coordinates')->where('zipcode', $request->zipcode)->get();
        if ($zipDetails->isNotEmpty()) {
            $location = $zipDetails->firstWhere('name', $request->location_name);
            if ($location) {
                // Store location details
                $data['pro_zipcode'] = $request->zipcode;
                $data['zip_coordinate_id'] = $location->id;
                $data['pro_location_name'] = $location->name;
                $data['pro_lat'] = $location->lat;
                $data['pro_lon'] = $location->lon;
            } else {
                session()->flash('error', 'Selected location is not valid.');
                return redirect()->back()->withInput();
            }
        } else {
            session()->flash('error', 'No locations found for the given zipcode.');
            return redirect()->back()->withInput();
        }

        // Handle custom address if checked
        if ($request->has('customCheckforadress') && $request->customCheckforadress) {
            $data['custom_address'] = $request->custom_address;
        }
        // Insert the product data into the database
        DB::table('products')->insert($data);

        // Return a success message and redirect
        session()->flash('success', 'Product Created Successfully');
        return redirect()->route('front.addlisting.index');
    }

    public function update(Request $request, $encryptedId)
    {
        // Decrypt the product ID
        $productId = decrypt($encryptedId);

        // Retrieve the product from the database
        $product = Product::findOrFail($productId);

        // Ensure the user is authenticated (vendor)
        $vendorId = auth()->id();

        // Validate the request inputs
        $request->validate([
            'product_name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'parent_sub_cat' => 'nullable|integer',
            'child_sub_cat' => 'nullable|integer',
            'product_code' => 'required|string|max:255',
            'product_quantity' => 'required|integer',
            'product_status' => 'required|string|in:Active,Inactive',
            'pickup_start_time' => 'required|date_format:H:i',
            'pickup_end_time' => 'required|date_format:H:i|after:pickup_start_time',
            'product_expires' => 'nullable|date|after:today',
            'product_description' => 'nullable|string',
            'thumbnail_image' => 'nullable|mimes:jpeg,png,webp|max:2048',
            'zipcode' => 'required|string|max:10',
            'location_name' => 'required|string',
        ]);

        // Update product details
        $product->product_name = $request->product_name;
        $product->category_id = $request->category_id;
        $product->sub_cat_id = $request->parent_sub_cat;
        $product->child_sub_cat_id = $request->child_sub_cat;
        $product->product_code = $request->product_code;
        $product->product_quantity = $request->product_quantity;
        $product->product_status = $request->product_status;
        $product->pickup_start_time = $request->pickup_start_time;
        $product->pickup_end_time = $request->pickup_end_time;
        $product->product_expires = $request->product_expires;
        $product->product_description = $request->product_description;
        $product->updated_at = now();

        // Handle file upload for thumbnail image
        if ($request->hasFile('thumbnail_image')) {
            // Delete the old thumbnail image if exists
            if ($product->product_thumbnail_image && file_exists(public_path('images/products/' . $product->product_thumbnail_image))) {
                unlink(public_path('images/products/' . $product->product_thumbnail_image));
            }

            $path = 'images/products/';
            $img = $request->file('thumbnail_image');
            $file_name = rand(1000, 9999) . '-' . $img->getClientOriginalName();
            $img->move(public_path($path), $file_name);
            $product->product_thumbnail_image = $file_name;
        }

        $getProduct = [];
        if ($request->hasFile('gallery_images')) {
            $products = $request->file('gallery_images');

            foreach ($products as $eachProduct) {
                $path = 'images/products/';
                $file_name = rand(0000, 9999) . '-' . $eachProduct->getClientOriginalName();
                $eachProduct->move($path, $file_name);
                //Image::make($eachProduct)->resize(500,370)->save($path.$file_name);

                $getProduct[] = $file_name;
            }
            $images = json_decode($product->product_image);
            $path = 'images/products/';
            if (isset($images)) {
                foreach ($images as $eachImage) {
                    unlink($path . $eachImage);
                }
            }

            $singleProduct = json_encode($getProduct);

            $product->product_image = $singleProduct;

        }

        // Handle location details
        $zipDetails = DB::table('zip_coordinates')->where('zipcode', $request->zipcode)->get();
        if ($zipDetails->isNotEmpty()) {
            $location = $zipDetails->firstWhere('name', $request->location_name);
            if ($location) {
                $product->pro_zipcode = $request->zipcode;
                $product->zip_coordinate_id = $location->id;
                $product->pro_location_name = $location->name;
                $product->pro_lat = $location->lat;
                $product->pro_lon = $location->lon;
            } else {
                session()->flash('error', 'Selected location is not valid.');
                return redirect()->back()->withInput();
            }
        } else {
            session()->flash('error', 'No locations found for the given zipcode.');
            return redirect()->back()->withInput();
        }

        // Handle custom address if the checkbox is checked
        if ($request->has('customCheckforadress') && $request->customCheckforadress) {
            $product->custom_address = $request->custom_address;
        } else {
            $product->custom_address = null;
        }

        // Save the updated product
        $product->save();

        // Return success message and redirect
        session()->flash('success', 'Product updated successfully');
        return redirect()->route('front.addlisting.index');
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
