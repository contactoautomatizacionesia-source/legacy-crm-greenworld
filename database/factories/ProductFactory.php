<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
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
            'attributes' => [null],
            'user_id' => 1,
            'name' => $ProductName = $this->faker->sentence(),
            'slug' => Str::slug($ProductName),
            'product_type' => $this->faker->sentence(),
            'status' => 'true',
            'description' => $this->faker->sentence(),
            'short_description' => $this->faker->sentence(),
            'sku' => $this->faker->randomNumber(),
            'total_sales' => $this->faker->randomNumber(),
            'tax_class' => $this->faker->sentence(),
            'stock_quantity' => $this->faker->boolean(),
            'weight' => $this->faker->text(10),
            'parent_id' => $this->faker->numberBetween(1, 100),
            'stock_status' => $this->faker->numberBetween(1, 100),
        ];
    }
}
