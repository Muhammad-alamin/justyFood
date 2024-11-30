<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInParentSubCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('parent_sub_categories', function (Blueprint $table) {
            $table->longText('sub_cat_name_italian')->after('sub_cat_name_german')->nullable();
            $table->longText('sub_cat_name_french')->after('sub_cat_name_italian')->nullable();
            $table->longText('sub_cat_name_spanish')->after('sub_cat_name_french')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('parent_sub_categories', function (Blueprint $table) {
            //
        });
    }
}
