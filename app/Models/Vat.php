<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Vat extends Model
{
    
    protected $fillable = [
        'tax_location',
        'tax_percentage',
    ];
}
