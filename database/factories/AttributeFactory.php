<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttributeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $AttributeName = $this->faker->sentence(),
            'slug' => Str::slug($AttributeName),
            'attribute_type' => $this->faker->text(10),
            'categories_filter' => $this->faker->text(10),
            'attribute_values_order' => $this->faker->numberBetween(100,200),
        ];
    }
}
