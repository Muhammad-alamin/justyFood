<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCloumnToDeliveryChargesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_charges', function (Blueprint $table) {
            $table->string('delivery_location_german')->after('delivery_location')->nullable();
            $table->string('delivery_location_italian')->after('delivery_location_german')->nullable();
            $table->string('delivery_location_french')->after('delivery_location_italian')->nullable();
            $table->string('delivery_location_spanish')->after('delivery_location_french')->nullable();


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_charges', function (Blueprint $table) {
            //
        });
    }
}
