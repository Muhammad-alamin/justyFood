<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\ShippingCharge; // Assuming the correct namespace and model name
use Illuminate\Http\Request;

class DeliveryChargeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['deliveryCharges'] = ShippingCharge::all(); // Fetch all shipping charges
        return view('admin.delivery_charge.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.delivery_charge.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate the form inputs
        $request->validate([
            'delivery_product_quantity' => 'required|numeric',
            'range' => 'required|string',
            'delivery_product_price' => 'required|numeric',
        ]);

        // Save the new shipping charge
        $shippingCharge = new ShippingCharge();
        $shippingCharge->delivery_product_quantity = $request->delivery_product_quantity;
        $shippingCharge->range = $request->range;
        $shippingCharge->delivery_product_price = $request->delivery_product_price;
        $shippingCharge->save();

        session()->flash('success', 'Shipping Charge Created Successfully');
        return redirect()->route('delivery_charge.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $deliveryCharge = ShippingCharge::findOrFail(decrypt($id));
        return view('admin.delivery_charge.edit', compact('deliveryCharge'));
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
        // Validate the form inputs
        $request->validate([
            'delivery_product_quantity' => 'required|numeric',
            'range' => 'required|string',
            'delivery_product_price' => 'required|numeric',
        ]);

        // Update the existing shipping charge
        $shippingCharge = ShippingCharge::findOrFail(decrypt($id));
        $shippingCharge->delivery_product_quantity = $request->delivery_product_quantity;
        $shippingCharge->range = $request->range;
        $shippingCharge->delivery_product_price = $request->delivery_product_price;
        $shippingCharge->save();

        session()->flash('success', 'Shipping Charge Updated Successfully');
        return redirect()->route('delivery_charge.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {
        $shippingCharge = ShippingCharge::findOrFail(decrypt($id));
        $shippingCharge->delete();

        session()->flash('success', 'Shipping Charge Deleted Successfully');
        return redirect()->route('delivery_charge.index');
    }
}
