<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnOfProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->longText('product_name_italian')->after('product_name_german')->nullable();
            $table->longText('product_name_french')->after('product_name_italian')->nullable();
            $table->longText('product_name_spanish')->after('product_name_french')->nullable();
            $table->longText('product_description_italian')->after('product_description_german')->nullable();
            $table->longText('product_description_french')->after('product_description_italian')->nullable();
            $table->longText('product_description_spanish')->after('product_description_french')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
}
