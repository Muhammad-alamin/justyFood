<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnBetweenProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('zip_coordinate_id')->nullable()->after('brand_id');
            $table->string('pro_zipcode')->nullable()->after('zip_coordinate_id');
            $table->string('pro_location_name')->nullable()->after('pro_zipcode');
            $table->decimal('pro_lat', 10, 6)->nullable()->after('pro_location_name');
            $table->decimal('pro_lon', 10, 6)->nullable()->after('pro_lat');
            $table->text('custom_address')->nullable()->after('pro_lon');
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
