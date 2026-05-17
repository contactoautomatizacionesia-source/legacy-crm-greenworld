<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\Menu as SeedersMenu;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Inventory::factory(2)->create();
        \App\Models\User::factory(1)->create();
        \App\Models\MetaData::factory(3)->create();
        \App\Models\Attribute::factory(3)->create();
        \App\Models\AttributeValue::factory(1)->create();
        \App\Models\Customer::factory(3)->create();
        \App\Models\Order::factory(3)->create();
        \App\Models\Product::factory(3)->create();
        //\App\Models\Categories::factory(3)->create();
        \App\Models\AdditionalField::factory(3)->create();
       // \App\Models\OrderProduct::factory(1)->create();
        \App\Models\Supplier::factory(3)->create();
        \App\Models\Brand::factory(3)->create();
        \App\Models\Tag::factory(3)->create();
        \App\Models\Country::factory(3)->create();
        \App\Models\DeliveryDateBrand::factory(3)->create();

        $this->call([
            SeedersMenu::class,
        ]);
    }
}
