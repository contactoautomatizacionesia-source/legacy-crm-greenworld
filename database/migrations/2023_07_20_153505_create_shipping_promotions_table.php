<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShippingPromotionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shipping_promotions', function (Blueprint $table) {
            $table->id();

            $table->text('type')->nullable();
            $table->text('template')->nullable();
            $table->text('promotion_code')->nullable();
            $table->text('flash_products')->nullable();
            $table->text('banner')->nullable();
            $table->text('scheduled_date')->nullable();
            $table->text('allow_professionals')->nullable();
            $table->text('belong_groups')->nullable();
            $table->text('bought_clients')->nullable();
            $table->text('not_bought_clients')->nullable();
            $table->text('allow_no_purchase')->nullable();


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
        Schema::dropIfExists('shipping_promotions');
    }
}
