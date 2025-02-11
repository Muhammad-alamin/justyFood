<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\PaymentId;
use App\Models\Product;
use App\Models\User;
use App\Models\ZipCoordinate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use phpDocumentor\Reflection\DocBlock\Tags\Return_;
use function GuzzleHttp\Promise\all;
use App\Models\ChildSubCategory;
use App\Models\ParentSubCategory;

class ProductController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['products'] = DB::table('products')
            ->join('categories', 'products.category_id', 'categories.id')
            ->join('users', 'products.vendor_id', 'users.id')
            ->select('categories.category_name', 'users.name', 'products.*')
            ->where('product_status','Active')
            ->orderBy('products.id', 'DESC')
            ->paginate(8);

        return view('vendor.product.index', $data);
    }

    public function expired()
    {
        $currentDate = Carbon::now()->format('Y-m-d'); // Current date
        $data['products'] = DB::table('products')
            ->where('product_expires', '<', $currentDate) // Select expired products
            ->paginate(8);
        return view('vendor.product.expired', $data);
    }

    public function details($id)
    {
        $d_id = decrypt($id);
        $product = DB::table('products')
            ->join('categories', 'products.category_id', 'categories.id')
            ->join('users', 'products.vendor_id', 'users.id')
            ->select('categories.category_name', 'users.name', 'products.*')
            ->where('products.id', $d_id)
            ->first();
        return view('vendor.product.details', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $vendorId = auth()->id(); // Replace with the actual method to get the vendor's ID
        $paymentSettings = PaymentId::where('vendor_id', $vendorId)->first();
        $data['categories'] = Category::all();
        $data['users'] = User::all();
        $data['brands'] = Brand::all();
        return view('vendor.product.create', $data, compact('paymentSettings'));
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $vendorId = auth()->id(); // Get the authenticated vendor's ID
        // $paymentSettings = PaymentId::where('vendor_id', $vendorId)->first();

        // // Check if payment is unapproved
        // if (!$paymentSettings || $paymentSettings->payment_approval === 'Unapproved') {
        //     return redirect()->back()->withErrors([
        //         'payment' => 'Please configure and get your payment ID approved before uploading products.',
        //     ]);
        // }

        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo-Konto kann nichts ändern! Danke.');
            return redirect()->route('products.index');
        } else {
            $validatedData = $request->validate([
                'category_id' => 'required',
                'product_name' => 'required',
                'thumbnail_image' => 'mimes:jpeg,png,webp',
                'product_regular_price' => [
                    'required',
                    'regex:/^\d+(\.\d{1,2})?$/', // Ensures the price has a dot as decimal separator
                ],
                'product_quantity' => 'required',
                'product_status' => 'required',
                'location_name' => 'required',
                'zipcode' => 'required',
                'pickup_start_time' => 'required',
                'pickup_end_time' => 'required',
                'product_expires' => 'nullable|date|after:today',
            ], [
                'product_regular_price.regex' => 'Bitte verwenden Sie einen Punkt (.) für die Dezimalstelle (z.B. 18.99)',
                'product_discount_price.regex' => 'Bitte verwenden Sie einen Punkt (.) für die Dezimalstelle (z.B. 18.99)',
            ]);


            $data = [];

            $data['category_id'] = $request->category_id;
            $data['sub_cat_id'] = $request->parent_sub_cat;
            $data['child_sub_cat_id'] = $request->child_sub_cat;
            $data['vendor_id'] = auth()->user()->id;
            $data['product_name'] = $request->product_name;
            $data['product_description'] = $request->product_description;
            $data['product_code'] = $request->product_code;
            $data['product_regular_price'] = $request->product_regular_price;
            $data['product_discount_price'] = $request->product_discount_price;
            $data['product_quantity'] = $request->product_quantity;
            $data['custom_address'] = $request->custom_address;
            $data['product_status'] = $request->product_status;
            $data['product_expires'] = $request->product_expires;
            $data['pickup_start_time'] = $request->pickup_start_time;
            $data['pickup_end_time'] = $request->pickup_end_time;
            $data['monday_open'] = $request->monday_open;
            $data['monday_close'] = $request->monday_close;
            $data['tuesday_open'] = $request->tuesday_open;
            $data['tuesday_close'] = $request->tuesday_close;
            $data['wednesday_open'] = $request->wednesday_open;
            $data['wednesday_close'] = $request->wednesday_close;
            $data['thursday_open'] = $request->thursday_open;
            $data['thursday_close'] = $request->thursday_close;
            $data['friday_open'] = $request->friday_open;
            $data['friday_close'] = $request->friday_close;
            $data['saturday_open'] = $request->saturday_open;
            $data['saturday_close'] = $request->saturday_close;
            $data['sunday_open'] = $request->sunday_open;
            $data['sunday_close'] = $request->sunday_close;
            $data['product_approval'] = 'Approved';
            $data['created_at'] = \Carbon\Carbon::now()->toDateTimeString();

            // Find location details from zip_coordinates table
            $zipDetails = DB::table('zip_coordinates')->where('zipcode', $request->zipcode)->get();

            // Check if multiple locations are available for the entered zipcode
            if ($zipDetails->isNotEmpty()) {
                // Determine the selected location (either from the input or select dropdown)
                $selectedLocation = $request->location_name;

                // Get the selected location data
                $location = $zipDetails->firstWhere('name', $selectedLocation);

                if ($location) {
                    // Store the selected location's details
                    $data['pro_zipcode'] = $request->zipcode;
                    $data['zip_coordinate_id'] = $location->id;
                    $data['pro_location_name'] = $location->name;
                    $data['pro_lat'] = $location->lat;
                    $data['pro_lon'] = $location->lon;
                } else {
                    // If no valid location was selected, show an error
                    session()->flash('error', 'Der ausgewählte Standort ist ungültig.');
                    return redirect()->back()->withInput();
                }
            } else {
                session()->flash('error', 'Für die angegebene Postleitzahl wurden keine Standorte gefunden.');
                return redirect()->back()->withInput();
            }

            // Handle file upload for thumbnail image
            if ($request->hasFile('thumbnail_image')) {
                $path = 'images/products/';
                $img = $request->file('thumbnail_image');
                $file_name = rand(0000, 9999) . '-' . $img->getClientOriginalName();
                $img->move($path, $file_name);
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
                        $image->move($path, $file_name);

                        // Add the image name to the array
                        $imagePaths[] = $file_name;
                    }
                }

                // Encode the array of image names into JSON
                if (count($imagePaths) > 0) {
                    $data['product_image'] = json_encode($imagePaths);
                }
            }

            // Insert product data into the database
            DB::table('products')->insert($data);
            session()->flash('success', 'Produkt erfolgreich erstellt');
            return redirect()->route('products.index');
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $d_id = decrypt($id);
        $product = Product::find($d_id);
        // dd($product);
        $categories = Category::all();
        $parent_cat = ParentSubCategory::all();
        $child_cat = ChildSubCategory::all();
        return view('vendor.product.edit', compact('product', 'categories', 'parent_cat', 'child_cat'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo-Konto kann nichts ändern! Danke.');
            return redirect()->route('products.index');
        } else {
            // Validation
            $validatedData = $request->validate([
                'category_id' => 'required',
                'product_name' => 'required',
                'thumbnail_image' => 'mimes:jpeg,png,webp',
                'product_regular_price' => [
                    'required',
                    'regex:/^\d+(\.\d{1,2})?$/', // Ensures the price has a dot as decimal separator
                ],
                'product_quantity' => 'required',
                'product_status' => 'required',
                'location_name' => 'required',
                'zipcode' => 'required',
                'pickup_start_time' => 'required',
                'pickup_end_time' => 'required',
                'product_expires' => 'nullable|date|after:today',
            ], [
                'product_regular_price.regex' => 'Bitte verwenden Sie einen Punkt (.) für die Dezimalstelle (z.B. 18.99)',
                'product_discount_price.regex' => 'Bitte verwenden Sie einen Punkt (.) für die Dezimalstelle (z.B. 18.99)',
            ]);

            $d_id = decrypt($id);
            $product = Product::find($d_id);

            // Update product data
            $product->category_id = $request->category_id;
            $product->sub_cat_id = $request->parent_sub_cat;
            $product->child_sub_cat_id = $request->child_sub_cat;
            $product->vendor_id = auth()->user()->id;
            $product->product_name = $request->product_name;
            $product->product_description = $request->product_description;
            $product->product_code = $request->product_code;
            $product->product_regular_price = $request->product_regular_price;
            $product->product_discount_price = $request->product_discount_price;
            $product->product_quantity = $request->product_quantity;
            $product->custom_address = $request->custom_address;
            $product->product_status = $request->product_status;
            $product->product_expires = $request->product_expires;
            // Convert time to 24 hour format for the database
            $product->pickup_start_time = $request->pickup_start_time;
            $product->pickup_end_time = $request->pickup_end_time;
            $product->monday_open = $request->monday_open;
            $product->monday_close = $request->monday_close;
            $product->tuesday_open = $request->tuesday_open;
            $product->tuesday_close = $request->tuesday_close;
            $product->wednesday_open = $request->wednesday_open;
            $product->wednesday_close = $request->wednesday_close;
            $product->thursday_open = $request->thursday_open;
            $product->thursday_close = $request->thursday_close;
            $product->friday_open = $request->friday_open;
            $product->friday_close = $request->friday_close;
            $product->saturday_open = $request->saturday_open;
            $product->saturday_close = $request->saturday_close;
            $product->sunday_open = $request->sunday_open;
            $product->sunday_close = $request->sunday_close;
            $product->product_approval = 'Approved';
            $product->updated_at = \Carbon\Carbon::now()->toDateTimeString();

            // Find location details from zip_coordinates table
            $zipDetails = DB::table('zip_coordinates')->where('zipcode', $request->zipcode)->get();

            if ($zipDetails->isNotEmpty()) {
                // Determine the selected location (either from the input or select dropdown)
                $selectedLocation = $request->location_name;
                $location = $zipDetails->firstWhere('name', $selectedLocation);

                if ($location) {
                    // Store location details
                    $product->pro_zipcode = $request->zipcode;
                    $product->zip_coordinate_id = $location->id;
                    $product->pro_location_name = $location->name;
                    $product->pro_lat = $location->lat;
                    $product->pro_lon = $location->lon;
                } else {
                    session()->flash('error', 'Der ausgewählte Standort ist ungültig.');
                    return redirect()->back()->withInput();
                }
            } else {
                session()->flash('error', 'Für die angegebene Postleitzahl wurden keine Standorte gefunden.');
                return redirect()->back()->withInput();
            }

            // Handle file upload for thumbnail image
            if ($request->hasFile('thumbnail_image')) {
                $path = 'images/products/';
                $img = $request->file('thumbnail_image');
                $file_name = rand(0000, 9999) . '-' . $img->getClientOriginalName();
                $img->move($path, $file_name);
                $product->product_thumbnail_image = $file_name;

                // // Delete old thumbnail if it exists
                if ($product->product_thumbnail_image != null && file_exists($product->product_thumbnail_image)) {
                    unlink($product->product_thumbnail_image);
                }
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

            // Update product in the database
            $product->save();

            session()->flash('success', 'Produkt erfolgreich aktualisiert');
            return redirect()->route('products.index');
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {


    }

    public function delete($id)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo-Konto kann nichts ändern! Danke.');
            return redirect()->route('products.index');
        } else {
            $d_id = decrypt($id);
            $product = Product::find($d_id);
            if ($product->product_thumbnail_image != null && file_exists($product->product_thumbnail_image)) {
                unlink($product->product_thumbnail_image);
            }
            Product::destroy($d_id);
            session()->flash('success', 'Lebensmittel erfolgreich gelöscht');
            return redirect()->route('products.index');
        }
    }

    public function productList()
    {
        $data['products'] = DB::table('products')
            ->join('categories', 'products.category_id', 'categories.id')
            ->join('users', 'products.vendor_id', 'users.id')
            ->select('categories.category_name', 'users.name', 'products.*')
            ->orderBy('products.id', 'DESC')
            ->paginate(8);
        return view('vendor.stock.product', $data);
    }

    public function stockEdit($id)
    {
        $product_id = Crypt::decryptString($id);
        $data['product'] = Product::find($product_id);
        return view('vendor.stock.edit', $data);
    }

    public function stockUpdate(Request $request, $id)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo-Konto kann nichts ändern! Danke.');
            return redirect()->route('stock.product');
        } else {
            $request->validate([
                'product_quantity' => 'required',
            ]);
            $product_id = Crypt::decryptString($id);
            $product = Product::find($product_id);

            $product->product_quantity = $request->product_quantity;
            $product->save();
            session()->flash('success', 'Bestand erfolgreich aktualisiert');
            return redirect()->route('stock.product');
        }
    }
}
