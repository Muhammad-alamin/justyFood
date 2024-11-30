<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use phpDocumentor\Reflection\DocBlock\Tags\Return_;
use function GuzzleHttp\Promise\all;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data ['products'] = DB::table('products')
            ->join('categories','products.category_id', 'categories.id')
            ->join('users','products.vendor_id', 'users.id')
            ->select('categories.category_name','users.name','products.*')
            ->orderBy('products.id','DESC')
            ->get();

        return view('vendor.product.index',$data);
    }

    public function details($id){
        $data ['product'] = DB::table('products')
            ->join('categories','products.category_id', 'categories.id')
            ->join('users','products.user_id', 'users.id')
            ->join('brands','products.brand_id', 'brands.id')
            ->select('categories.category_name','users.name','brands.brand_name','products.*')
            ->where('products.id',$id)
            ->first();
        return view('vendor.product.details',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['categories'] = Category::all();
        $data ['users'] = User::all();
        $data ['brands'] = Brand::all();
        return view('vendor.product.create',$data);
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account cannot change anything! Thanks.');
            return redirect()->route('products.index');
        } else {
            $request->validate([
                'category_id' => 'required',
                'product_name' => 'required',
                'thumbnail_image' => 'mimes:jpeg,png,webp',
                'product_regular_price' => 'required',
                'product_quantity' => 'required',
                'product_status' => 'required',
                'location_name' => 'required',
                'zipcode' => 'required',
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
                    session()->flash('error', 'Selected location is not valid.');
                    return redirect()->back()->withInput();
                }
            } else {
                session()->flash('error', 'No locations found for the given zipcode.');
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
            
            // Insert product data into the database
            DB::table('products')->insert($data);
            session()->flash('success', 'Product Created Successfully');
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
        $data['categories'] = Category::where('types','=','product')->get();
        $data['brands'] = Brand::all();
        $data['product']= Product::find($id);
        return view('vendor.product.edit',$data);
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
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('products.index');
        }
        else
        {
            $request->validate([
                'category_id' => 'required',
                'product_name' => 'required',
                'product_image' => 'mimes:jpeg,png',
                'thumbnail_image' => 'mimes:jpeg,png',
                'product_regular_price' => 'required',
            ]);

            $d_id = decrypt($id);
            $product = Product::find($d_id);

            $product->category_id = $request->category_id;
            $product->user_id = auth()->user()->id;
            $product->brand_id = $request->brand_id;
            $product->product_name = $request->product_name;
            $product->product_description = $request->product_description;
            $product->product_sku = $request->product_sku;
            $product->product_code = $request->product_code;
            $product->product_buying_date = $request->product_buying_date;
            $product->product_regular_price = $request->product_regular_price;
            $product->product_discount_price = $request->product_discount_price;
            $product->product_quantity = $request->product_quantity;
            $product->product_stock = $request->product_stock;
            $product->product_discount_percent = $request->product_discount_percent;
            $product->product_discount_amount = $request->product_discount_amount;
            $product->product_size = json_encode($request->product_size);
            $product->product_status = $request->product_status;
            $product->product_approval = 'Approved';

            if ($request->hasFile('thumbnail_image')){

                $path = 'images/products/';
                $img = $request->file('thumbnail_image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);


                if ($product->product_thumbnail_image != null && file_exists($product->product_thumbnail_image)){
                    unlink($product->product_thumbnail_image);
                }

                $product->product_thumbnail_image = $file_name;



            }

            $getProduct=[];
            if($request->hasFile('images'))
            {
                $products = $request->file('images');

                foreach ( $products as $eachProduct) {
                    $path = 'images/products/';
                    $file_name = rand(0000,9999).'-'.$eachProduct->getClientOriginalName();
                    $eachProduct->move($path,$file_name);
                    //Image::make($eachProduct)->resize(500,370)->save($path.$file_name);

                    $getProduct[] = $file_name;
                }
                $images = json_decode($product->product_image);
                $path = 'images/products/';
                if (isset($images)){
                    foreach ($images as $eachImage){
                        unlink($path . $eachImage);
                    }
                }

                $singleProduct = json_encode($getProduct);

                $product->product_image = $singleProduct;

            }

            $product->save();
            session()->flash('success', 'Product Updated Successfully');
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

    public function delete($id){
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('products.index');
        }
        else
        {
            $attribute = DB::table('attributes')
                ->join('products','attributes.product_id', 'products.id')
                ->select('attributes.product_id','products.*')
                ->where('attributes.product_id',$id)
                ->first();
            $product = Product::find($id);


            if (!empty($attribute->product_id)){
                session()->flash('warning','Product not deleted  because at first deleted Attribute');
                return redirect()->route('products.index');
            }
            else{
                $images = json_decode($product->product_image);
                $path = 'images/products/';

                foreach ($images as $eachImage) {
                    unlink($path . $eachImage);
                }
                Product::destroy($id);
                session()->flash('success', 'Product Deleted Successfully');
                return redirect()->route('products.index');
            }
        }
    }

    public function productList(){
        $data ['products'] = DB::table('products')
            ->join('categories','products.category_id', 'categories.id')
            ->join('users','products.user_id', 'users.id')
            ->join('brands','products.brand_id', 'brands.id')
            ->select('categories.category_name','users.name','brands.brand_name','products.*')
            ->orderBy('products.id','DESC')
            ->get();
        return view('vendor.stock.product',$data);
    }

    public function stockEdit($id){
        $product_id = Crypt::decryptString($id);
        $data['product']= Product::find($product_id);
        return view('vendor.stock.edit',$data);
    }

    public function stockUpdate(Request $request, $id){
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('stock.product');
        }
        else
        {
            $request->validate([
                'product_quantity' => 'required',
            ]);
            $product_id = Crypt::decryptString($id);
            $product = Product::find($product_id);

            $product->product_quantity = $request->product_quantity;
            $product->save();
            session()->flash('success', 'Stock Updated Successfully');
            return redirect()->route('stock.product');
        }
    }
}
