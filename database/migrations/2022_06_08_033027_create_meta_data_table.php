<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMetaDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('meta_data', function (Blueprint $table) {
            $table->id();

            $table->string('woo_product_id')->nullable();
            $table->string('stock_local')->nullable();
            $table->string('barcode')->nullable();
            $table->boolean('product_coupon')->nullable();
            $table->string('proxima_entrada_de_stock')->nullable();
            // $table->json('aditional_pricings')->nullable();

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
        Schema::dropIfExists('meta_data');
    }
}
