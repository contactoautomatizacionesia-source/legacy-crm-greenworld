<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'billing_first_name' => $this->faker->text(15),
            'billing_last_name' => $this->faker->text(15),
            'billing_company' => $this->faker->text(15),
            'billing_address_1' => $this->faker->text(15),
            'billing_city' => $this->faker->text(15),
            'billing_state' => $this->faker->text(15),
            'billing_postcode' => $this->faker->randomNumber(),
            'billing_country' => $this->faker->text(15),
            'billing_email' => $this->faker->text(15),
            'billing_nif' => $this->faker->text(15),
            'billing_observations' => $this->faker->text(15),
            'billing_phone' => $this->faker->randomNumber(),
        ];
    }
}
