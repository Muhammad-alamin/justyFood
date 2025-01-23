<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentId;
use Illuminate\Support\Facades\Mail;

class VendorPaymentController extends Controller
{
    public function create()
    {
        // Check if payment settings already exist for the logged-in vendor
        $vendorId = auth()->id();
        $paymentSettings = PaymentId::where('vendor_id', $vendorId)->first();

        return view('vendor.payment.create', compact('paymentSettings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_id' => 'required',
        ]);

        $vendorId = auth()->id();

        PaymentId::create([
            'vendor_id' => $vendorId,
            'payment_id' => $request->payment_id,
            'payment_approval' => 'unapproved',
        ]);

        // Notify admin via email
        Mail::raw("Eine neue Zahlungs-ID wurde vom Anbieter ID hinzugefügt: {$vendorId}", function ($message) {
            $message->to('admin@example.com')->subject('Neue Zahlungs-ID hinzugefügt');
        });

        session()->flash('success', 'Zahlungs-ID erfolgreich hinzugefügt. Warten auf Genehmigung durch den Administrator.');
        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'payment_id' => 'required',
        ]);

        $paymentSettings = PaymentId::findOrFail($id);

        $paymentSettings->update([
            'payment_id' => $request->payment_id,
            'payment_approval' => 'unapproved',
        ]);

        session()->flash('success', 'Zahlungs-ID erfolgreich aktualisiert. Warten auf Genehmigung durch den Administrator.');
        return redirect()->back();
    }
}
