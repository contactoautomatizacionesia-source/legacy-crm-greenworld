<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCouponsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();

            $table->text('woo_id')->nullable();
            $table->text('code')->nullable();
            $table->text('discount_type')->nullable();
            $table->text('amount')->nullable();
            $table->text('individual_use')->nullable();
            $table->text('exclude_sale_items')->nullable();
            $table->text('minimum_amount')->nullable();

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
        Schema::dropIfExists('coupons');
    }
}
