<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AdditionalFieldFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
        // 'brand' => $this->faker->text(10), 
        // 'supplier' => $this->faker->text(10), 
        'internal_id' => $this->faker->numberBetween(10,20), 
        'cash_on_delivery' => $this->faker->boolean(), 
        'volume' => $this->faker->numberBetween(10,20), 
        'reference' => $this->faker->numberBetween(10,20), 
        'min_amount' => $this->faker->numberBetween(10,20), 
        'multiple' => $this->faker->numberBetween(10,20), 
        'supplier_stock' => $this->faker->numberBetween(10,20), 
        'supplier_purchase_units' => $this->faker->numberBetween(10,20), 
        // 'product_coupon' => $this->faker->boolean(),
        'date_prox_stock' => $this->faker->numberBetween(10,20), 
        'delivery_place_out_stock' => $this->faker->numberBetween(10,20), 
        'prox_stock' => $this->faker->text(10), 
        'type_management_stock' => $this->faker->text(10), 
        ];
    }
}
