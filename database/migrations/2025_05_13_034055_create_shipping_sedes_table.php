<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shipping_sedes', function (Blueprint $table) {
            $table->id();
            $table->string('provider_name')->comment('Nombre del proveedor');
            $table->string('pickup_address')->comment('Dirección de recogida');
            $table->string('pickup_city')->comment('Población de recogida');
            $table->string('pickup_province')->comment('Provincia de recogida');
            $table->string('postal_code', 10)->comment('Código postal');
            $table->string('country', 2)->comment('País (iniciales)');
            $table->string('phone', 20)->comment('Teléfono');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_sedes');
    }
};
