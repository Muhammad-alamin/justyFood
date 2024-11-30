<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfessionalcategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('professionalcategories', function (Blueprint $table) {
            $table->id();
            $table->string('professional_category_name')->nullable();
            $table->string('professional_category_name_german')->nullable();
            $table->string('professional_category_name_italian')->nullable();
            $table->string('professional_category_name_french')->nullable();
            $table->string('professional_category_name_spanish')->nullable();
            $table->text('title')->nullable();
            $table->text('title_name_german')->nullable();
            $table->text('title_name_italian')->nullable();
            $table->text('title_name_french')->nullable();
            $table->text('title_name_spanish')->nullable();
            $table->longText('description')->nullable();
            $table->longText('description_name_german')->nullable();
            $table->longText('description_name_italian')->nullable();
            $table->longText('description_name_french')->nullable();
            $table->longText('description_name_spanish')->nullable();
            $table->text('banner')->nullable();
            $table->text('category_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('professionalcategories');
    }
}
