<?php
/**
 * Factory para tabla suppliers_brands (CRM).
 * Relaciona marcas con proveedores.
 * Los suppliers se crean primero, luego las relaciones se poblan
 * mediante MissingTablesSeeder o SuppliersBrandsSeeder.
 */
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Supplier;
use App\Models\Brand;

class SuppliersBrandsFactory extends Factory
{
    protected $model = \App\Models\SuppliersBrands::class;

    public function definition(): array
    {
        return [
            'brand_id'    => Brand::inRandomOrder()->value('id'),
            'supplier_id' => Supplier::inRandomOrder()->value('id'),
        ];
    }
}
