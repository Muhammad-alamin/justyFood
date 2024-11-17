<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\Professionalcategory;
use App\Model\Product;
use App\Model\ProfessionalCategoryProduct;

class ProfessionalCategoryProductController extends Controller
{
    // Display the list of professional category products
    public function index()
    {
        $data['professional_category_products'] = ProfessionalCategoryProduct::with(['category', 'product'])->get();
        return view('admin.professional_category_product.index', $data);
    }

    // Show the form for creating a new professional category product
    public function create()
    {
        $data['professional_categories'] = Professionalcategory::all();
        $data['professional_categories_product'] = Product::all();
        return view('admin.professional_category_product.create', $data);
    }

    // Store a new professional category product in the database
    public function store(Request $request)
    {
        // Validate form data
        $request->validate([
            'category_id' => 'required|exists:professionalcategories,id',
            'product_id' => 'required|exists:products,id',
        ]);

        $categoryProduct = new ProfessionalCategoryProduct();
        $categoryProduct->professional_category_id = $request->category_id;
        $categoryProduct->professional_category_product_id = $request->product_id;
        $categoryProduct->save();

        return redirect()->route('admin.professional_category_product.index')->with('success', 'Professional Category Product added successfully.');
    }

    // Show the form for editing an existing professional category product
    public function edit($id)
    {
        $data['professional_categories'] = Professionalcategory::all();
        $data['professional_categories_product'] = Product::all();
        $data['categoryProduct'] = ProfessionalCategoryProduct::findOrFail($id);

        return view('admin.professional_category_product.edit', $data);
    }

    // Update an existing professional category product
    public function update(Request $request, $id)
    {
        // Validate form data
        $request->validate([
            'category_id' => 'required|exists:professionalcategories,id',
            'product_id' => 'required|exists:products,id',
        ]);

        $categoryProduct = ProfessionalCategoryProduct::findOrFail($id);
        $categoryProduct->professional_category_id = $request->category_id;
        $categoryProduct->professional_category_product_id = $request->product_id;
        $categoryProduct->save();

        return redirect()->route('admin.professional_category_product.index')->with('success', 'Professional Category Product updated successfully.');
    }

    // Delete a professional category product
    public function delete($id)
    {
        $categoryProduct = ProfessionalCategoryProduct::findOrFail($id);
        $categoryProduct->delete();

        return redirect()->route('admin.professional_category_product.index')->with('success', 'Professional Category Product deleted successfully.');
    }
}
