<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DeliveryDateBrandFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'brand_id' => 1,
            'country' => $this->faker->text(8),
            'delivery_day' => $this->faker->text(8),
            'end_delivery_day' => $this->faker->text(8),
            'delivery_day_2' => $this->faker->text(8),
            'end_delivery_day_2' => $this->faker->text(8),
            'shipping_information' => $this->faker->text(8),
            'visible' => 0,
        ];
    }
}
