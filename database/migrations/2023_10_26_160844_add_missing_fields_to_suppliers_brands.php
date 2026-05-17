<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingFieldsToSuppliersBrands extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('suppliers_brands', function (Blueprint $table) {
            $table->text('country')->nullable();
            $table->text('delivery_day')->nullable();
            $table->text('end_delivery_day')->nullable();
            $table->text('delivery_day_2')->nullable();
            $table->text('end_delivery_day_2')->nullable();
            $table->text('delivery_day_3')->nullable();
            $table->text('end_delivery_day_3')->nullable();
            $table->text('shipping_information')->nullable();
            $table->text('visible')->nullable();
            $table->text('restrictions')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('suppliers_brands', function (Blueprint $table) {
            //
        });
    }
}
