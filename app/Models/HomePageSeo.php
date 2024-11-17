<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageSeo extends Model
{
    protected $fillable = [
        'mainpage_seo_title',
        'mainpage_seo_keywords',
        'mainpage_seo_description',
    ];
}
