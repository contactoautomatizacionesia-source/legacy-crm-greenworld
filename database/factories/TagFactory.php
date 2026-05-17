<?php

namespace Database\Factories;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $labelSlug = $this->faker->text(10),
            'slug' => Str::slug($labelSlug),
            'publish' => 1,
        ];
    }
}
