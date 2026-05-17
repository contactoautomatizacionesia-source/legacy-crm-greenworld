<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoriesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $CategoryName = $this->faker->sentence(),
            'description' => $this->faker->sentence(),
            'body' => $this->faker->sentence(),
            'product_orders' => $this->faker->sentence(),
            'hidden_filters' => $this->faker->sentence(),
            'parent_category' => $this->faker->sentence(),
            'hidden_filters' => $this->faker->sentence(),
            'editor_message' => $this->faker->sentence(),
            'rating' => $this->faker->sentence(),
            'slug' => Str::slug($CategoryName),
            'products_number' => $this->faker->numberBetween(1, 100),
            'publish' => 'false',
        ];
    }
}
