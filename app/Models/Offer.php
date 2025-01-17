<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'food_owner_id',
        'customer_id',
        'product_id',
        'offer_quantity',
        'offer_note',
        'offer_status',
        'confirmation_code',
    ];
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
    public function foodOwner()
    {
        return $this->belongsTo(User::class, 'food_owner_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

}
