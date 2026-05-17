<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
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
            // 'price' => $this->faker->numberBetween(1, 100),
            'sale_price' => $this->faker->numberBetween(1, 100),
            'name' => $this->faker->sentence(),
        ];
    }
}
