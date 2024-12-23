<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\PaymentId;
use App\Models\User;
use Illuminate\Http\Request;
use Log;
use Mollie\Laravel\Facades\Mollie;
use Session;
use Mollie\Api\MollieApiClient;


class PaymentController extends Controller
{

    public function initiatePayment(Request $request)
{
    $validatedData = $request->validate([
        'price' => 'required|numeric|min:0',
        'coupon_code' => 'nullable|string',
        'vendor_id' => 'required|exists:users,id', // Ensure the vendor exists
    ]);

    $price = number_format($validatedData['price'], 2, '.', '');
    $vendorId = $validatedData['vendor_id'];

    // Calculate split amounts
    $commission = \DB::table('brand_commissions')
        ->where('vendor_id', $vendorId)
        ->first();
    if (!$commission) {
        return response()->json(['error' => 'Commission not configured for vendor.'], 400);
    }
    $commissionPercentage = $commission->percentage;
    $vendorShare = $price * ((100 - $commissionPercentage) / 100);
    $adminProfit = $price * ($commissionPercentage / 100);

    $mollie = new MollieApiClient();
    $mollie->setApiKey(config('services.mollie.key')); // Admin API key

    $payment = [
        "amount" => [
            "currency" => "EUR",
            "value" => $price,
        ],
        "description" => "Abc Product",
        "redirectUrl" => route('payment.success'),
        "splits" => [
            [
                "amount" => [
                    "currency" => "EUR",
                    "value" => "0.50"
                ],
                "recipient" => "YOUR_RECIPIENT_1_ID",
            ],
            [
                "amount" => [
                    "currency" => "EUR",
                    "value" => "0.50"
                ],
                "recipient" => "YOUR_RECIPIENT_2_ID",
            ],
        ],
    ];

    $payment = $mollie->payments->create([
        "amount" => [
            "currency" => "EUR",
            "value" => $price,
        ],
        "description" => "Order Payment",
        "redirectUrl" => route('order.success'),
        "metadata" => [
            'vendor_id' => $vendorId,
            'admin_profit' => $adminProfit,
            'vendor_share' => $vendorShare,
        ],
    ]);


    Session::put('payment_id', $payment->id);
    return response()->json(['payment_url' => $payment->getCheckoutUrl()]);
}

public function paymentSuccess(Request $request)
{
    $paymentId = Session::get('payment_id');
    $mollie = new MollieApiClient();
    $mollie->setApiKey(config('services.mollie.key')); // Admin API key

    $payment = $mollie->payments->get($paymentId);

    if ($payment->isPaid()) {
        $metadata = $payment->metadata;
        $vendorId = $metadata->vendor_id;
        $vendorShare = $metadata->vendor_share;
        $adminProfit = $metadata->admin_profit;

        // Log admin profit
        \DB::table('payments')->insert([
            'payment_id' => $paymentId,
            'vendor_id' => $vendorId,
            'vendor_share' => $vendorShare,
            'admin_profit' => $adminProfit,
            'created_at' => now(),
        ]);

        // Transfer vendor share
        $this->transferToVendor($vendorId, $vendorShare);

        return view('payment.success', ['message' => 'Payment successful.']);
    } else {
        return redirect('/payment-failed')->with('error', 'Payment failed.');
    }
}


private function transferToVendor($vendorId, $vendorShare)
{
    $vendor = \DB::table('payment_ids')->where('vendor_id', $vendorId)->first();
    if (!$vendor || !$vendor->payment_id) {
        throw new \Exception("Vendor's Mollie account is not configured.");
    }

    $mollie = new MollieApiClient();
    $mollie->setApiKey($vendor->payment_id); // Vendor's API key

    try {
        $transfer = $mollie->payments->create([
            "amount" => [
                "currency" => "EUR",
                "value" => number_format($vendorShare, 2, '.', ''),
            ],
            "description" => "Vendor Payout",
            "redirectUrl" => route('vendor.payout.success'), // Redirect after payment success
            "webhookUrl" => route('vendor.payout.webhook'), // Mollie will call this on status update
        ]);

        // Redirect vendor to the Mollie checkout page
        return redirect($transfer->_links->checkout->href);
    } catch (\Mollie\Api\Exceptions\ApiException $e) {
        Log::error("Vendor payout error", ['vendor_id' => $vendorId, 'error' => $e->getMessage()]);
        throw new \Exception("Error during vendor payout: " . $e->getMessage());
    }
}


public function payoutWebhook(Request $request)
{
    $mollie = new MollieApiClient();
    $mollie->setApiKey(config('mollie.key')); // Use admin's API key for the webhook

    try {
        $payment = $mollie->payments->get($request->id);

        if ($payment->isPaid()) {
            Log::info('Vendor payout completed', ['payment_id' => $payment->id]);

            // Update the database to reflect the payout status
            \DB::table('payment_ids')->where('payment_id', $payment->id)->update([
                'payment_approval' => 'Paid',
                'updated_at' => now(),
            ]);
        }
    } catch (\Mollie\Api\Exceptions\ApiException $e) {
        Log::error("Error in Mollie Webhook", ['error' => $e->getMessage()]);
    }

    return response()->json(['status' => 'ok']);
}



public function payoutSuccess(Request $request)
{
    return view('vendor.payout.success', [
        'message' => 'Vendor payout completed successfully.',
    ]);
}


}
