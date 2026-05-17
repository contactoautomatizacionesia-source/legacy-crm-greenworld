<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('woo_product_id')->nullable();
            $table->string('parent_id')->nullable();

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users');

            $table->unsignedBigInteger('additional_id')->nullable();
            $table->foreign('additional_id')->references('id')->on('additional_fields');

            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->foreign('supplier_id')->references('id')->on('suppliers');

            $table->unsignedBigInteger('brand_id')->nullable();
            $table->foreign('brand_id')->references('id')->on('brands');

            $table->text('tags_id')->nullable();

            $table->text('categories_id')->nullable();

            $table->string('sku');
            $table->text('attributes')->nullable();
            $table->string('name')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->string('product_type')->nullable();
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->nullable();
            $table->string('total_sales')->nullable();
            $table->string('tax_class')->nullable();
            $table->string('shipping_class')->nullable();
            $table->bigInteger('stock_quantity')->nullable();
            $table->text('images')->nullable();
            $table->text('pdfs')->nullable();
            $table->string('weight')->nullable();
            $table->text('dimensions')->nullable();

            $table->text('related_ids')->nullable();
            $table->text('related_blogs')->nullable();

            $table->string('stock_status')->nullable();
            $table->string('import_status')->nullable();
            $table->integer('publish')->nullable();
            $table->integer('translate_status')->nullable();
            $table->integer('product_status')->nullable();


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
        Schema::dropIfExists('products');
    }
}
