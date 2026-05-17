<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MetaDataFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'woo_product_id' => 1,
            'stock_local' => $this->faker->sentence(),
            'barcode' => $this->faker->sentence(),
            'product_coupon' => $this->faker->boolean(),
            'proxima_entrada_de_stock' => $this->faker->sentence(),
        ];
    }
}
