<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class ChildSubCategory extends Model
{
    public function categories(){
        return $this->belongsTo(Category::class,'parent_category_id');
    }

    public function parentSubcategory()
    {
        return $this->belongsTo(ParentSubCategory::class, 'sub_cat_id', 'id');
    }

}
