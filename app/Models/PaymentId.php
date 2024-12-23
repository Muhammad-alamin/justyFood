<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentId extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'payment_id',
        'payment_approval',
    ];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
}
