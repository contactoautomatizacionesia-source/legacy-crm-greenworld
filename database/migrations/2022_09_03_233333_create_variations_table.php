<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVariationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('variations', function (Blueprint $table) {
            $table->id();
            $table->string('parent_sku')->nullable();
            $table->string('sku');
            $table->string('name')->nullable();
            $table->integer('position', 0);
            $table->text('images')->nullable();
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->text('attributes')->nullable();
            $table->text('variations')->nullable();
            $table->text('shipping_class')->nullable();
            $table->unsignedBigInteger('inventory_id')->nullable();
            $table->foreign('inventory_id')->references('id')->on('inventories');
            $table->unsignedBigInteger('additional_id')->nullable();
            $table->foreign('additional_id')->references('id')->on('additional_fields');
            $table->text('weight')->nullable();
            // $table->foreign('woo_product_id')->references('woo_product_id')->on('inventories');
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
        Schema::dropIfExists('variations');
    }
}
