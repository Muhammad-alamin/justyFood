<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ProfessionalCategoryProduct extends Model
{
    // Define the relationship to the Professionalcategory model
    public function category()
    {
        return $this->belongsTo(Professionalcategory::class, 'professional_category_id');
    }

    // Define the relationship to the Product model
    public function product()
    {
        return $this->belongsTo(Product::class, 'professional_category_product_id');
    }
}
