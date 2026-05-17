<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryDateBrandsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_date_brands', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('brand_id')->nullable();
            $table->foreign('brand_id')->references('id')->on('brands');

            $table->text('country')->nullable();
            $table->text('delivery_day')->nullable();
            $table->text('end_delivery_day')->nullable();
            $table->text('delivery_day_2')->nullable();
            $table->text('end_delivery_day_2')->nullable();
            $table->text('shipping_information')->nullable();
            $table->text('visible')->nullable();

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
        Schema::dropIfExists('delivery_date_brands');
    }
}
