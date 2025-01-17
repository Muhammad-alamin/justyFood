<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OfferCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $customer;
    public $foodOwner;
    public $offer;

    /**
     * Create a new message instance.
     *
     * @param $customer
     * @param $foodOwner
     * @param $offer
     */
    public function __construct($customer, $foodOwner, $offer, $offerCode)
    {
        $this->customer = $customer;
        $this->foodOwner = $foodOwner;
        $this->offer = $offer;
        $this->offerCode = $offerCode;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.offer.created')
            ->with([
                'customerName' => $this->customer->name,
                'foodOwnerName' => $this->foodOwner->name,
                'offerId' => $this->offer->id,
                'offerCode' => $this->offerCode,
            ]);
    }
}
