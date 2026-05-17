<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Menu extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $menus = [
            ['type' => 'footer', 'url' => '/forgot', 'name' => 'Restore password', 'group' => 'mycount', 'order' => 1, 'publish' => 1, 'readonly' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'footer', 'url' => '/helf', 'name' => 'Need Help', 'group' => 'mycount', 'order' => 2, 'publish' => 1, 'readonly' => 0, 'created_at' => now(), 'updated_at' => now()],
            
            ['type' => 'footer', 'url' => '/contact', 'name' => 'Contact Us', 'group' => 'contact', 'order' => 1, 'publish' => 1, 'readonly' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'footer', 'url' => 'mailto:', 'name' => 'contacto@verdeyvida.com', 'group' => 'contact', 'order' => 2, 'publish' => 0, 'readonly' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'footer', 'url' => 'tel:', 'name' => '+34 931 78 00 79', 'group' => 'contact', 'order' => 3, 'publish' => 1, 'readonly' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'footer', 'url' => '/about', 'name' => 'About us', 'group' => 'contact', 'order' => 4, 'publish' => 1, 'readonly' => 0, 'created_at' => now(), 'updated_at' => now()],

            ['type' => 'footer', 'url' => '/policies_/privacy_policy', 'name' => 'Privacy Policy', 'group' => 'others', 'order' => 1, 'publish' => 1, 'readonly' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'footer', 'url' => '/policies_/cookies_policy', 'name' => 'Cookies policy', 'group' => 'others', 'order' => 2, 'publish' => 1, 'readonly' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'footer', 'url' => '/policies_/legal_notice_conditions_use', 'name' => 'Legal notice and conditions of use', 'group' => 'others', 'order' => 3, 'publish' => 0, 'readonly' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'footer', 'url' => '/policies_/returns_refunds', 'name' => 'returns and refunds', 'group' => 'others', 'order' => 4, 'publish' => 1, 'readonly' => 0, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($menus as $menu){
            DB::table('menus')->insert($menu);
        }
    }
}
