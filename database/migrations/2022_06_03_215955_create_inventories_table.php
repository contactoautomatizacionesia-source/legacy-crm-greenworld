<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('woo_product_id')->nullable();
            $table->string('parent_id')->nullable();
            $table->string('parent_sku')->nullable();
            $table->string('sku')->nullable();
            $table->string('referencia')->nullable();
            $table->text('name')->nullable();
            $table->string('product_type')->nullable();
            // $table->string('price')->nullable();
            $table->string('regular_price')->nullable();
            $table->string('sale_price')->nullable();
            $table->string('stock_local')->nullable();
            $table->string('stock_proveedor')->nullable();
            $table->string('precio_de_costo')->nullable();
            $table->string('precio_de_costo_oferta')->nullable();
            $table->string('precio_de_transporte')->nullable();
            // $table->string('_francia_price')->nullable();
            $table->string('_francia_regular_price')->nullable();
            $table->string('_francia_sale_price')->nullable();
            // $table->string('_portugal_price')->nullable();
            $table->string('_portugal_regular_price')->nullable();
            $table->string('_portugal_sale_price')->nullable();
            // $table->string('_belgica_price')->nullable();
            $table->string('_belgica_regular_price')->nullable();
            $table->string('_belgica_sale_price')->nullable();
            // $table->string('_dinamarca_price')->nullable();
            $table->string('_dinamarca_regular_price')->nullable();
            $table->string('_dinamarca_sale_price')->nullable();
            // $table->string('_irlanda_price')->nullable();
            $table->string('_irlanda_regular_price')->nullable();
            $table->string('_irlanda_sale_price')->nullable();
            $table->integer('imported')->nullable();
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
        Schema::dropIfExists('inventories');
    }
}
