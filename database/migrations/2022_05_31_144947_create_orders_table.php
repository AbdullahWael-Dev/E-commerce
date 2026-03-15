<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('subtotal');
            $table->string('discount')->default(0);
            $table->string('tax');
            $table->string('total');
            $table->string('firstname');
            $table->string('lastname');
            $table->string('country');
            $table->string('mobile');
            $table->string('governorate');
            $table->string('address');
            $table->enum('status',['Ordered','Out-For-Delivery','Under-Preparing','Completed','Canceled'])->default('Ordered');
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
        Schema::dropIfExists('orders');
    }
}
