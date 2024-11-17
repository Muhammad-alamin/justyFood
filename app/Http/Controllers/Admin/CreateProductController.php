<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Attributes;
use App\Model\Category;
use App\ChildSubCategory;
use App\Model\Brand;
use App\ParentSubCategory;
use App\Model\Product;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreateProductController extends Controller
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
            ->select('categories.category_name','products.*')
            ->orderBy('products.id','DESC')
            ->get();
        return view('admin.product.index',$data);
    }

    public function details($id){

        $d_id = decrypt($id);
        $product = Product::with(['attributes', 'category','ParentSubcategory', 'childSubcategory'])->where('id',$d_id)->first();

        return view('admin.product.details', compact('product'));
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
        return view('admin.product.create',$data);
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
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('products.index');
        }
        else
        {
            // dd($request);
            $request->validate([
                'category_id' => 'required',
                'product_name' => 'required',
                'thumbnail_image' => 'mimes:jpeg,png,webp',
                'product_regular_price' => 'required',
                'product_quantity' => 'required',
                'product_status' => 'required',
            ]);

            $data =  new Product();

            $data->category_id = $request->category_id;
            $data->brand_id = $request->brand_id;
            $data->parent_sub_cat_id = $request->parent_sub_cat;
            $data->child_sub_cat_id = $request->child_sub_cat;
            $data->product_name = $request->product_name;
            $data->product_content = $request->product_content;
            $data->product_description = $request->product_description;
            $data->product_name_german = $request->product_name_german;
            $data->product_name_italian = $request->product_name_italian;
            $data->product_name_french = $request->product_name_french;
            $data->product_name_spanish = $request->product_name_spanish;
            $data->product_description_german = $request->product_description_german;
            $data->product_description_italian = $request->product_description_italian;;
            $data->product_description_french = $request->product_description_french;
            $data->product_description_spanish = $request->product_description_spanish;
            $data->sku = $request->sku;
            $data->product_code = $request->product_code;
            $data->product_buying_date = $request->product_buying_date;
            $data->product_regular_price = $request->product_regular_price;
            $data->product_discount_price = $request->product_discount_price;
            $data->product_quantity = $request->product_quantity;
            $data->product_discount_percent = $request->product_discount_percent;
            $data->product_discount_amount = $request->product_discount_amount;
            $data->product_status = $request->product_status;
            $data->product_approval = 'Approved';

             // Set SEO attributes
             $data->seo_title = $request->seo_title;
             $data->seo_description = $request->seo_description;
             // Handle keywords if stored as an array
             if ($request->has('seo_keywords')) {
                 $seoKeywords = json_encode($request->seo_keywords);
                 $data->seo_keywords = $seoKeywords;
             }

            if ($request->has('featured_product'))
            {
                $data->featured_products = $request->featured_product;
            }
            if ($request->has('best_selling'))
            {
                $data->best_selling_products = $request->best_selling;
            }
            if ($request->has('popular_product'))
            {
                $data->popular_products = $request->popular_product;
            }


            if ($request->hasFile('thumbnail_image')){

                $path = 'images/products/';
                $img = $request->file('thumbnail_image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);


                // if ($data['product_thumbnail_image'] != null && file_exists($data['product_thumbnail_image'])){
                //     unlink($data['product_thumbnail_image']);
                // }

                $data->product_thumbnail_image = $file_name;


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

                $singleProduct = json_encode($getProduct);

                $data->product_image = $singleProduct;

            }

            $data->Save();

            $d = $request->all();
            foreach ($d['product_sku'] as $key=>$val){
                if(!empty($val)){

                    $attribute = new Attributes();
                    $attribute->product_id = $data->id;
                    $attribute->attributes_sku = $val;
                    $attribute->attributes_colour = $d['product_colour'][$key];
                    $attribute->attributes_size = $d['product_size'][$key];
                    $attribute->attributes_price = $d['product_price'][$key];
                    $attribute->attributes_stock = $d['product_stock'][$key];
                    $attribute->save();
                }
            }

            session()->flash('success', 'Product Created Successfully');
            return redirect()->route('admin.products.index');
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
        $product = Product::with(['attributes'])->findOrFail($d_id);
        // dd($product);
        $categories = Category::all();
        $parent_cat = ParentSubCategory::all();
        $child_cat = ChildSubCategory::all();
        $data['brands'] = Brand::all();
        return view('admin.product.edit',$data, compact('product', 'categories', 'parent_cat', 'child_cat'));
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
            return redirect()->route('admin.product.approval');
        }
        else
        {
            $request->validate([
                'category_id' => 'required',
                'product_name' => 'required',
                'thumbnail_image' => 'mimes:jpeg,png,webp',
                'product_regular_price' => 'required',
            ]);
            $d_id = decrypt($id);
            $data = Product::find($d_id);

            $data->category_id = $request->category_id;
            $data->brand_id = $request->brand_id;
            $data->parent_sub_cat_id = $request->parent_sub_cat;
            $data->child_sub_cat_id = $request->child_sub_cat;
            $data->product_name = $request->product_name;
            $data->product_content = $request->product_content;
            $data->product_description = $request->product_description;
            $data->product_name_german = $request->product_name_german;
            $data->product_name_italian = $request->product_name_italian;
            $data->product_name_french = $request->product_name_french;
            $data->product_name_spanish = $request->product_name_spanish;
            $data->product_description_german = $request->product_description_german;
            $data->product_description_italian = $request->product_description_italian;;
            $data->product_description_french = $request->product_description_french;
            $data->product_description_spanish = $request->product_description_spanish;
            $data->sku = $request->sku;
            $data->product_code = $request->product_code;
            $data->product_buying_date = $request->product_buying_date;
            $data->product_regular_price = $request->product_regular_price;
            $data->product_discount_price = $request->product_discount_price;
            $data->product_quantity = $request->product_quantity;
            $data->product_discount_percent = $request->product_discount_percent;
            $data->product_discount_amount = $request->product_discount_amount;
            $data->product_status = $request->product_status;
            $data->product_approval = 'Approved';

            // Update SEO attributes
            $data->seo_title = $request->seo_title;
            $data->seo_description = $request->seo_description;
            // Handle keywords if stored as an array
            if ($request->has('seo_keywords')) {
                $seoKeywords = json_encode($request->seo_keywords);
                $data->seo_keywords = $seoKeywords;
            } else {
                $data->seo_keywords = null; // Set to null if not provided
            }

            if ($request->has('featured_product'))
            {
                $data->featured_products = $request->featured_product;
            }
            if ($request->has('best_selling'))
            {
                $data->best_selling_products = $request->best_selling;
            }
            if ($request->has('popular_product'))
            {
                $data->popular_products = $request->popular_product;
            }


            if ($request->hasFile('thumbnail_image')){

                $path = 'images/products/';
                $img = $request->file('thumbnail_image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);


                if ($data->product_thumbnail_image != null && file_exists($data->product_thumbnail_image)){
                    unlink($data->product_thumbnail_image);
                }

                $data->product_thumbnail_image = $file_name;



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
                $images = json_decode($data->product_image);
                $path = 'images/products/';
                if (isset($images)){
                    foreach ($images as $eachImage){
                        unlink($path . $eachImage);
                    }
                }

                $singleProduct = json_encode($getProduct);

                $data->product_image = $singleProduct;

            }

            $data->save();

            $d = $request->all();
            $attributes = Attributes::where('product_id', $d_id)->get();

            if(isset($d['product_sku'])){
                foreach ($d['product_sku'] as $key => $skuData) {
                    if (!empty($skuData)) {
                        if (isset($attributes[$key])) {
                            $sku = $attributes[$key];
                        } else {
                            $sku = new Attributes();
                            $sku->product_id = $d_id;
                        }
    
                        $sku->attributes_sku = $d['product_sku'][$key];
                        $sku->attributes_colour = $d['product_colour'][$key];
                        $sku->attributes_size = $d['product_size'][$key];
                        $sku->attributes_price = $d['product_price'][$key];
                        $sku->attributes_stock = $d['product_stock'][$key];
                        $sku->save();
                    }
                }
            }
            session()->flash('success', 'Product Updated Successfully');
            return redirect()->route('admin.products.index');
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
            return redirect()->route('admin.products.index');
        }
        else
        {
            $d_id = decrypt($id);
            $attribute = DB::table('attributes')
                ->join('products','attributes.product_id', 'products.id')
                ->select('attributes.product_id','products.*')
                ->where('attributes.product_id',$d_id)
                ->first();
            $product = Product::find($d_id);


            if (!empty($attribute->product_id)){
                session()->flash('warning','Product not deleted  because at first deleted Attribute');
                return redirect()->route('admin.products.index');
            }
            else{
                $images = json_decode($product->product_image);
                $path = 'images/products/';

                foreach ($images as $eachImage) {
                    unlink($path . $eachImage);
                }
                Product::destroy($d_id);
                session()->flash('success', 'Product Deleted Successfully');
                return redirect()->route('admin.products.index');
            }
        }
    }
}
