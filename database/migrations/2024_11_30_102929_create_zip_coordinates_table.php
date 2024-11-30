<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateZipCoordinatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('zip_coordinates', function (Blueprint $table) {
            $table->id();
            $table->integer('loc_id');
            $table->string('zipcode');
            $table->string('name');
            $table->decimal('lat', 10, 6);
            $table->decimal('lon', 10, 6);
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
        Schema::dropIfExists('zip_coordinates');
    }

}
