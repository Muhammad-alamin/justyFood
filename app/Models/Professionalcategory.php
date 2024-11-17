<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Professionalcategory extends Model
{
    // Define the fillable fields
    protected $fillable = [
        'professional_category_name',
        'professional_category_name_german',
        'professional_category_name_italian',
        'professional_category_name_french',
        'professional_category_name_spanish',
        'title',
        'title_name_german',
        'title_name_italian',
        'title_name_french',
        'title_name_spanish',
        'description',
        'description_name_german',
        'description_name_italian',
        'description_name_french',
        'description_name_spanish',
        'banner',
        'category_image',
    ];

    public function ProfessionalCategoryProduct()
    {
        return $this->hasMany(ProfessionalCategoryProduct::class, 'professional_category_id');
    }
}
