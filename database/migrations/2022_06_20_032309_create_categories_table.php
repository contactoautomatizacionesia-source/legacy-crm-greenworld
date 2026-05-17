<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            $table->text('name')->nullable();
            $table->text('description')->nullable();
            $table->text('body')->nullable();
            $table->text('product_orders')->nullable();
            $table->integer('products_number')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->integer('level')->default(1);
            $table->text('hidden_filters')->nullable();
            $table->text('rating')->nullable();
            $table->text('slug')->nullable();
            $table->text('publish')->nullable();
            $table->text('editor_message')->nullable();
            $table->text('menu_html')->nullable();
            $table->integer('translate_status')->nullable();

            $table->timestamps();

            $table->foreign('parent_id')
            ->references('id')
            ->on('categories')
            ->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories');
    }
}
