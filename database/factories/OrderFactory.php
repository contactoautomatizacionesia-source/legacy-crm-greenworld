<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'parent_id' => 1,
            'user_id' => 1,
            'status' => $this->faker->text(15),
            'currency' => $this->faker->text(15),
            'prices_include_tax' => $this->faker->boolean(),
            'discount_total' => $this->faker->randomNumber(),
            'discount_tax' => $this->faker->randomNumber(),
            'shipping_total' => $this->faker->randomNumber(),
            'shipping_tax' => $this->faker->randomNumber(),
            'cart_tax' => $this->faker->randomNumber(),
            'total' => $this->faker->randomNumber(),
            'total_tax' => $this->faker->randomNumber(),
            'customer_id' => 1,
            'payment_method' => $this->faker->text(15),
            'payment_method_title' => $this->faker->text(15),
            'created_via' => $this->faker->text(15),
            'customer_note' => $this->faker->text(15),
            'date_completed' => $this->faker->boolean(),
            'date_paid' => $this->faker->boolean(),
            'number' => $this->faker->randomNumber(),
        ];
    }
}
