<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFulfillmentAttemptsTable extends Migration
{
    public function up()
    {
        Schema::create('fulfillment_attempts', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('order_id')->index();
            $table->string('warehouse', 32);
            $table->string('status', 32)->default('pending');
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::drop('fulfillment_attempts');
    }
}
