<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ParentSubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ParentSubcategoryController extends Controller
{
    public function view(){
        $data['categories'] = Category::orderBy('id','DESC')->get();
        return view('admin.parentSubCategory.create',$data);
    }

    public function index(){
        $data ['subCategories'] = DB::table('parent_sub_categories')
            ->join('categories','parent_sub_categories.parent_category_id', 'categories.id')
            ->select('categories.category_name','parent_sub_categories.*')
            ->orderBy('parent_sub_categories.id','DESC')
            ->get();
        return view('admin.parentSubCategory.index' ,$data);
    }

    public function store(Request $request){
        $request->validate([
            'sub_cate_name'   => 'required',
         ]);

         $category = new ParentSubCategory();

         $category->parent_category_id = $request->category_id;
         $category->sub_cat_name = $request->sub_cate_name;
         $category->sub_cat_name_german = $request->sub_cat_name_german;
         $category->sub_cat_name_italian = $request->sub_cat_name_italian;
         $category->sub_cat_name_french = $request->sub_cat_name_french;
         $category->sub_cat_name_spanish = $request->sub_cat_name_spanish;

         if ($request->hasFile('image')){

            $path = 'images/parentSubCategory';
            $img = $request->file('image');
            $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
            $img->move($path,$file_name);

            if ($category->sub_cat_image != null && file_exists($category->sub_cat_image)){
                unlink($category->sub_cat_image);
            }

            $category->sub_cat_image = $path .'/'. $file_name;

        }

         $category->save();
         session()->flash('success', 'Unterkategorie erfolgreich erstellt');
         return redirect()->route('admin.parent-sub-category.list');
    }

    public function edit($id){
        $d_id = decrypt($id);
        $data['categories'] = Category::all();
        $data['sub_category'] = ParentSubCategory::find($d_id);
        return view('admin.parentSubCategory.edit',$data);
    }

    public function update(Request $request, $id){
        $request->validate([
            'sub_cat_name'   => 'required',
         ]);

         $d_id = decrypt($id);
        $category = ParentSubCategory::find($d_id);
        $category->parent_category_id = $request->category_id;
         $category->sub_cat_name = $request->sub_cat_name;
         $category->sub_cat_name_german = $request->sub_cat_name_german;
         $category->sub_cat_name_italian = $request->sub_cat_name_italian;
        $category->sub_cat_name_french = $request->sub_cat_name_french;
        $category->sub_cat_name_spanish = $request->sub_cat_name_spanish;

        if ($request->hasFile('image')){

            $path = 'images/parentSubCategory';
            $img = $request->file('image');
            $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
            $img->move($path,$file_name);

            if ($category->sub_cat_image != null && file_exists($category->sub_cat_image)){
                unlink($category->sub_cat_image);
            }

            $category->sub_cat_image = $path .'/'. $file_name;

        }

        $category->save();
        session()->flash('success', 'Unterkategorie erfolgreich aktualisiert');
         return redirect()->route('admin.parent-sub-category.list');
    }

    public function delete($id){
        $d_id = decrypt($id);

        ParentSubCategory::destroy($d_id);
        session()->flash('success', 'Unterkategorie erfolgreich gelöscht');
        return redirect()->route('admin.parent-sub-category.list');
    }
}
