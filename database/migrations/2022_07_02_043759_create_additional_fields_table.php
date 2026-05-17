<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdditionalFieldsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('additional_fields', function (Blueprint $table) {
            $table->id();

            // $table->text('brand')->nullable();
            // $table->text('supplier')->nullable();
            $table->text('internal_id')->nullable();
            $table->string('sku');
            $table->string('parent_sku')->nullable();
            $table->string('product_type')->nullable();
            $table->boolean('cash_on_delivery')->nullable();
            $table->text('volume')->nullable();
            $table->text('reference')->nullable();
            $table->text('min_amount')->nullable();
            $table->text('multiple')->nullable();
            $table->text('supplier_stock')->nullable();
            $table->text('supplier_purchase_units')->nullable();
            $table->string('barcode')->nullable();
            $table->text('date_prox_stock')->nullable();
            $table->text('delivery_place_out_stock')->nullable();
            $table->text('prox_stock')->nullable();
            $table->text('type_management_stock')->nullable();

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
        Schema::dropIfExists('additional_fields');
    }
}
