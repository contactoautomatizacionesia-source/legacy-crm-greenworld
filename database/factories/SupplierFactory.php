<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->text(8),
            'slug' => $this->faker->text(8),
            'supplier_editor' => $this->faker->text(8),
            'publish' => 0,
        ];
    }
}
