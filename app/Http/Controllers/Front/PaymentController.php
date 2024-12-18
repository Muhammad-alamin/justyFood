<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Mollie\Laravel\Facades\Mollie;

class PaymentController extends Controller
{

    public function initiatePayment(Request $request)
{
    $validatedData = $request->validate([
        'price' => 'required|numeric|min:0',
        'coupon_code' => 'nullable|string',
    ]);

    $price = number_format($validatedData['price'], 2, '.', '');
    $couponCode = $validatedData['coupon_code'];

    // Create the payment
    $payment = Mollie::api()->payments->create([
        "amount" => [
            "currency" => "EUR",
            "value" => $price, // Price after coupon
        ],
        "description" => "Order Payment",
        "redirectUrl" => route('order.success'), // Redirect after payment success
        // "webhookUrl" => route('webhooks.mollie'), // Webhook for payment status
        "metadata" => [
            "coupon_code" => $couponCode,
        ],
    ]);

    // Return Mollie payment URL as JSON response
    return response()->json(['payment_url' => $payment->getCheckoutUrl()]);
}




    public function paymentSuccess()
    {
        return view('payment.success', [
            'message' => 'Thank you for your payment! Your order has been successfully placed.',
        ]);
    }


}
