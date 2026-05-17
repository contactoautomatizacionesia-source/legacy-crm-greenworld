<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OrderProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'order_id' => 1,
            'order_product' => $this->faker->text(15),
            'order_quantity' => $this->faker->numberBetween(1,30),
            'order_price' => $this->faker->numberBetween(1000,2000),
        ];
    }
}
