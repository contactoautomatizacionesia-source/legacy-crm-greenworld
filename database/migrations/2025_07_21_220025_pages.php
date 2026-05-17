<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Pages extends Migration
{
    /**
     * Run the migrations pages.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pages', function (Blueprint $table){
            $table->id();
            $table->string('title');
            $table->string('url');
            $table->boolean('published');
            $table->string('position');
            $table->string('location');
            $table->text('body');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations pages.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pages');
    }
}
