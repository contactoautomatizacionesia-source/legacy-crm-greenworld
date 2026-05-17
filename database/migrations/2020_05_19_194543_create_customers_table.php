<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->id();

                $table->string('billing_first_name');
                $table->string('billing_last_name');
                $table->string('billing_company')->nullable();
                $table->string('billing_address_1');
                $table->string('billing_city');
                $table->string('billing_state');
                $table->string('billing_postcode')->nullable();
                $table->string('billing_country')->nullable();
                $table->string('billing_email');
                $table->string('billing_phone')->nullable();
                $table->string('billing_nif')->nullable();
                $table->string('billing_observations')->nullable();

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
        Schema::dropIfExists('customers');
    }
}
