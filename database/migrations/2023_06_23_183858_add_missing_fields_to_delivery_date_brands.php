<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingFieldsToDeliveryDateBrands extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_date_brands', function (Blueprint $table) {
            $table->text('delivery_day_3')->nullable()->default(NULL)->after('end_delivery_day_2');
            $table->text('end_delivery_day_3')->nullable()->default(NULL)->after('delivery_day_3');
            $table->text('restriction')->nullable()->default(NULL)->after('visible');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_date_brands', function (Blueprint $table) {
            //
        });
    }
}
