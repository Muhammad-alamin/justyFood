<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentIdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_ids', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_id')->nullable();
            $table->text('payment_id')->nullable();
            $table->enum('payment_approval',['Approved','Unapproved'])->default('Unapproved');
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
        Schema::dropIfExists('payment_ids');
    }
}
