<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\Vat; // Assuming the correct namespace and model name


class VatController extends Controller
{
    // Display the list of VAT entries
    public function index()
    {
        $vats = Vat::all();
        return view('admin.vat.index', compact('vats'));
    }

    // Show the form to create a new VAT entry
    public function create()
    {
        return view('admin.vat.create');
    }

    // Store a new VAT entry
    public function store(Request $request)
    {
        $request->validate([
            'tax_location' => 'required|string',
            'tax_percentage' => 'required|numeric',
        ]);

        Vat::create([
            'tax_location' => $request->tax_location,
            'tax_percentage' => $request->tax_percentage,
        ]);

        return redirect()->route('admin.vat.index')->with('success', 'VAT created successfully.');
    }

    // Show the form to edit an existing VAT entry
    public function edit($id)
    {
        $vat = Vat::findOrFail(decrypt($id));
        return view('admin.vat.edit', compact('vat'));
    }

    // Update an existing VAT entry
    public function update(Request $request, $id)
    {
        $request->validate([
            'tax_location' => 'required|string|max:255',
            'tax_percentage' => 'required|numeric|min:0|max:100',
        ]);

        $vat = Vat::findOrFail(decrypt($id));
        $vat->update([
            'tax_location' => $request->tax_location,
            'tax_percentage' => $request->tax_percentage,
        ]);

        return redirect()->route('admin.vat.index')->with('success', 'VAT updated successfully.');
    }

    // Delete a VAT entry
    public function delete($id)
    {
        $vat = Vat::findOrFail(decrypt($id));
        $vat->delete();

        return redirect()->route('admin.vat.index')->with('success', 'VAT deleted successfully.');
    }
}
