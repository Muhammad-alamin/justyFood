<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInChildSubCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('child_sub_categories', function (Blueprint $table) {
            $table->longText('child_sub_cat_name_italian')->after('child_sub_cat_name_german')->nullable();
            $table->longText('child_sub_cat_name_french')->after('child_sub_cat_name_italian')->nullable();
            $table->longText('child_sub_cat_name_spanish')->after('child_sub_cat_name_french')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('child_sub_categories', function (Blueprint $table) {
            //
        });
    }
}
