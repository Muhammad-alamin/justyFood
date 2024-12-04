<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function products(){
        return $this->hasMany(Product::class);
    }
    public function parentSubcategories()
    {
        return $this->hasMany(ParentSubCategory::class, 'parent_category_id', 'id');
    }
}
