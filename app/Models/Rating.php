<?php

namespace App\Models;

use App\Models\Product;
use App\User;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    public function products(){
        return $this->belongsTo(Product::class,'product_id');
    }
    public function users(){
        return $this->belongsTo(\App\Models\User::class,'user_id');
    }
}
