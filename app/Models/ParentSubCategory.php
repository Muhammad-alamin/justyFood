<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class ParentSubCategory extends Model
{
       public function category()
    {
        return $this->belongsTo(Category::class, 'parent_category_id', 'id');
    }

    public function childSubcategories()
    {
        return $this->hasMany(ChildSubCategory::class, 'sub_cat_id', 'id');
    }
}
