<?php

namespace App\Models;

use App\Models\Product;
use App\User;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'review', // Add the 'review' field
        'rating', // Add the 'rating' field if not already included
        'rating_image', // Add the 'rating_image' field for image uploads
        'user_id', // If you're updating user_id, include it here
        'product_id', // If applicable, include this field as well
    ];
    
    public function products(){
        return $this->belongsTo(Product::class,'product_id');
    }
    public function users(){
        return $this->belongsTo(\App\Models\User::class,'user_id');
    }
}
