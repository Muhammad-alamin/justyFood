<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\Professionalcategory;
use Illuminate\Support\Facades\Storage;

class ProfessionalCategoryController extends Controller
{
    public function index()
    {
        $data['professional_categories'] = Professionalcategory::all();
        return view('admin.professional_category.index', $data);
    }

    public function create()
    {
        return view('admin.professional_category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'professional_category_name' => 'required|string|max:255',
            'professional_category_name_german' => 'nullable|string|max:255',
            'professional_category_name_italian' => 'nullable|string|max:255',
            'professional_category_name_french' => 'nullable|string|max:255',
            'professional_category_name_spanish' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'title_name_german' => 'nullable|string|max:255',
            'title_name_italian' => 'nullable|string|max:255',
            'title_name_french' => 'nullable|string|max:255',
            'title_name_spanish' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'description_name_german' => 'nullable|string',
            'description_name_italian' => 'nullable|string',
            'description_name_french' => 'nullable|string',
            'description_name_spanish' => 'nullable|string',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'professional_category_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
        ]);

        $category = new Professionalcategory();
        $category->fill($request->all());

        // Handle Banner Upload
        if ($request->hasFile('banner')) {
            $bannerPath = 'images/banner';
            $banner = $request->file('banner');
            $bannerName = time() . '-' . $banner->getClientOriginalName();
            $banner->move($bannerPath, $bannerName);
            $category->banner = $bannerPath . '/' . $bannerName;
        }

        // Handle Category Image Upload
        if ($request->hasFile('professional_category_image')) {
            $imagePath = 'images/professional_category_image';
            $image = $request->file('professional_category_image');
            $imageName = time() . '-' . $image->getClientOriginalName();
            $image->move($imagePath, $imageName);
            $category->category_image = $imagePath . '/' . $imageName;
        }

        $category->save();

        return redirect()->route('admin.professional_category.index')->with('success', 'Professional category created successfully.');
    }

    public function edit($id)
    {
        $category = Professionalcategory::findOrFail($id);
        return view('admin.professional_category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'professional_category_name' => 'required|string|max:255',
            'professional_category_name_german' => 'nullable|string|max:255',
            'professional_category_name_italian' => 'nullable|string|max:255',
            'professional_category_name_french' => 'nullable|string|max:255',
            'professional_category_name_spanish' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'title_name_german' => 'nullable|string|max:255',
            'title_name_italian' => 'nullable|string|max:255',
            'title_name_french' => 'nullable|string|max:255',
            'title_name_spanish' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'description_name_german' => 'nullable|string',
            'description_name_italian' => 'nullable|string',
            'description_name_french' => 'nullable|string',
            'description_name_spanish' => 'nullable|string',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'professional_category_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
        ]);

        $category = Professionalcategory::findOrFail($id);
        $category->fill($request->all());

        // Update Banner if uploaded
        if ($request->hasFile('banner')) {
            $bannerPath = 'images/banner';
            $banner = $request->file('banner');
            $bannerName = time() . '-' . $banner->getClientOriginalName();
            $banner->move($bannerPath, $bannerName);

            // Delete old banner if exists
            if ($category->banner && file_exists($category->banner)) {
                unlink($category->banner);
            }

            $category->banner = $bannerPath . '/' . $bannerName;
        }

        // Update Category Image if uploaded
        if ($request->hasFile('professional_category_image')) {
            $imagePath = 'images/professional_category_image';
            $image = $request->file('professional_category_image');
            $imageName = time() . '-' . $image->getClientOriginalName();
            $image->move($imagePath, $imageName);

            // Delete old image if exists
            if ($category->category_image && file_exists($category->category_image)) {
                unlink($category->category_image);
            }

            $category->category_image = $imagePath . '/' . $imageName;
        }

        $category->save();

        return redirect()->route('admin.professional_category.index')->with('success', 'Professional category updated successfully.');
    }

    public function delete($id)
    {
        $category = Professionalcategory::findOrFail($id);

        // Delete banner if exists
        if ($category->banner && file_exists($category->banner)) {
            unlink($category->banner);
        }

        // Delete category image if exists
        if ($category->category_image && file_exists($category->category_image)) {
            unlink($category->category_image);
        }

        $category->delete();

        return redirect()->route('admin.professional_category.index')->with('success', 'Professional category deleted successfully.');
    }
}
