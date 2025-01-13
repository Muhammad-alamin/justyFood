<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Category;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['categories'] = Category::all();
        return view('admin.category.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.category.create');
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
            session()->flash('error', 'Demo accounts are not allowed to make changes.');
            return redirect()->route('category.index');
        }

        $request->validate([
            'name' => 'required',
            'image' => 'mimes:jpeg,png|max:2048',
            'icon' => 'mimes:jpeg,png|max:2048',
        ]);

        $category = new Category();

        $category->category_name = $request->name;
        $category->category_name_german = $request->category_name_german;
        $category->category_name_italian = $request->category_name_italian;
        $category->category_name_french = $request->category_name_french;
        $category->category_name_spanish = $request->category_name_spanish;

        // Handle meta fields
        $category->meta_title = $request->meta_title;
        $category->meta_description = $request->meta_description;

        // Handle checkbox
        $category->display_homepage = $request->has('display_homepage') ? 1 : 0;

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = 'images/category';
            $img = $request->file('image');
            $file_name = uniqid() . '.' . $img->getClientOriginalExtension();
            $img->move($path, $file_name);

            // Delete old image if exists
            if ($category->category_image && file_exists($category->category_image)) {
                unlink($category->category_image);
            }

            $category->category_image = $path . '/' . $file_name;
        }

        // Handle icon upload
        if ($request->hasFile('icon')) {
            $path = 'images/category/icon';
            $icon = $request->file('icon');
            $file_name = uniqid() . '.' . $icon->getClientOriginalExtension();
            $icon->move($path, $file_name);

            // Delete old icon if exists
            if ($category->category_icon && file_exists($category->category_icon)) {
                unlink($category->category_icon);
            }

            $category->category_icon = $path . '/' . $file_name;
        }

        $category->save();

        session()->flash('success', 'Category added successfully.');
        return redirect()->route('category.index');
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
        $data['category'] = Category::find($d_id);
        return view('admin.category.edit', $data);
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
            session()->flash('error', 'Demo accounts are not allowed to make changes.');
            return redirect()->route('category.index');
        }

        $d_id = decrypt($id);

        $request->validate([
            'category_name' => 'required',
            'image' => 'mimes:jpeg,png|max:2048', // Optional max file size
        ]);

        $category = Category::find($d_id);

        // Update category details
        $category->category_name = $request->category_name;
        $category->category_name_german = $request->category_name_german;
        $category->category_name_italian = $request->category_name_italian;
        $category->category_name_french = $request->category_name_french;
        $category->category_name_spanish = $request->category_name_spanish;

        // Handle meta fields
        $category->meta_title = $request->meta_title;
        $category->meta_description = $request->meta_description;

        // Handle checkbox: default to 0 if unchecked
        $category->display_homepage = $request->has('display_homepage') ? 1 : 0;

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = 'images/category';
            $img = $request->file('image');
            $file_name = uniqid() . '.' . $img->getClientOriginalExtension();
            $img->move($path, $file_name);

            // Delete old image if it exists
            if ($category->category_image && file_exists($category->category_image)) {
                unlink($category->category_image);
            }

            $category->category_image = $path . '/' . $file_name;
        }

        // Handle icon upload
        if ($request->hasFile('icon')) {
            $path = 'images/category/icon';
            $icon = $request->file('icon');
            $file_name = uniqid() . '.' . $icon->getClientOriginalExtension();
            $icon->move($path, $file_name);

            // Delete old icon if exists
            if ($category->category_icon && file_exists($category->category_icon)) {
                unlink($category->category_icon);
            }

            $category->category_icon = $path . '/' . $file_name;
        }

        $category->save();

        session()->flash('success', 'Category updated successfully.');
        return redirect()->route('category.index');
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
    public function deleteCat($id)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('category.index');
        } else {
            $d_id = decrypt($id);
            $category = Category::find($d_id);

            if ($category->category_image != null && file_exists($category->category_image)) {
                unlink($category->category_image);
            }
            Category::destroy($d_id);
            session()->flash('success', 'Category Deleted Successfully');
            return redirect()->route('category.index');
        }
    }
}
