<?php

namespace App\Models;

use App\Models\ChildSubCategory;
use App\Models\ParentSubCategory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function attributes(){
        return $this->hasMany(Attributes::class,'product_id');
    }

    public function GalleryImage(){
        return $this->hasMany(GalleryImage::class,'product_id');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'pro_id');

    }
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function brandCommission(){
        return $this->belongsTo(BrandCommission::class, 'brand_id');
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function ParentSubcategory(){
        return $this->belongsTo(ParentSubCategory::class,'sub_cat_id');
    }

    public function childSubcategory(){
        return $this->belongsTo(ChildSubCategory::class,'child_sub_cat_id');
    }

    public function camPro()
    {
        return $this->hasMany(CampaignProduct::class);

    }
     public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'w_product_id');
    }

    public function comparisons()
    {
        return $this->hasMany(Compare::class, 'product_id');
    }
    public function ratings()
    {
        return $this->hasMany(Rating::class, 'product_id');
    }

    // Define the relationship with ZipCoordinate
    public function zipCoordinate()
    {
        return $this->belongsTo(ZipCoordinate::class, 'zip_coordinate_id'); // Adjust foreign key as needed
    }
}
