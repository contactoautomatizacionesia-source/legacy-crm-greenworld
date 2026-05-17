<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistoricalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historicals', function (Blueprint $table) {
            $table->id();
            $table->string('order_number');
            $table->string('order_date');
            $table->string('order_total');
            $table->string('delivery_name');
            $table->string('delivery_address');
            $table->string('delivery_city');
            $table->string('delivery_state');
            $table->string('delivery_postal_code');
            $table->string('delivery_email');
            $table->string('delivery_phone');
            $table->string('delivery_country_code');
            $table->string('billing_name');
            $table->string('billing_vat_id');
            $table->string('billing_address');
            $table->string('billing_city');
            $table->string('billing_state');
            $table->string('billing_postal_code');
            $table->string('billing_email');
            $table->string('billing_phone');
            $table->string('billing_country_code');
            $table->string('shipping_costs');
            $table->string('product_gtin');
            $table->string('product_sku');
            $table->string('product_name');
            $table->string('product_qty');
            $table->string('product_brand');
            $table->string('currency');
            $table->string('order_total_eur');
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
        Schema::dropIfExists('historicals');
    }
}
