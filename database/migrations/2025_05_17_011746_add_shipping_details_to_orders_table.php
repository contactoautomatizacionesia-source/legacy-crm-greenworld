<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddShippingDetailsToOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_type')->nullable()->after('updated_at'); // Added after 'updated_at' as a placeholder
            $table->string('carrier')->nullable()->after('shipping_type');
            $table->string('service')->nullable()->after('carrier');
            $table->unsignedBigInteger('pickup_location_id')->nullable()->after('service');
            $table->json('package_weights')->nullable()->after('pickup_location_id');

            // Add foreign key constraint if you have a shipping_sedes table
            $table->foreign('pickup_location_id')->references('id')->on('shipping_sedes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['pickup_location_id']); // Drop foreign key first
            $table->dropColumn([
                'shipping_type',
                'carrier',
                'service',
                'pickup_location_id',
                'package_weights',
            ]);
        });
    }
}
