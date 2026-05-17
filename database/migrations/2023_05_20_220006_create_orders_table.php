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
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->foreign('user_id')->references('id')->on('users');
                $table->string('status');
                $table->string('currency')->nullable();
                $table->boolean('prices_include_tax')->nullable();
                $table->string('discount_total')->nullable();
                $table->string('discount_tax')->nullable();
                $table->string('shipping_total')->nullable();
                $table->string('shipping_tax')->nullable();
                $table->string('cart_tax')->nullable();
                $table->string('total')->nullable();
                $table->string('total_tax')->nullable();
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->foreign('customer_id')->references('id')->on('customers')->nullable();
                $table->unsignedBigInteger('status_id')->nullable();
                $table->foreign('status_id')->references('id')->on('order_statuses')->nullable();
                $table->string('payment_method')->nullable();
                $table->string('print_label')->nullable();
                $table->string('shipping_method')->nullable();
                $table->string('payment_method_title')->nullable();
                $table->string('created_via')->nullable();
                $table->string('customer_note')->nullable();
                $table->boolean('date_completed')->nullable();
                $table->boolean('date_paid')->nullable();
                $table->string('number')->nullable();
                $table->string('recogida')->nullable();

                $table->timestamps();
            });
        }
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
