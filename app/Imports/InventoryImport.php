<?php

namespace App\Imports;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class InventoryImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row){
            // Inventory::updateOrCreate(
            //     [
            //         'sku' => $row['sku']
            //     ],
            //     [
            //     'sku'    => $row['sku'], 
            //     'price'    => $row['sale_price'] ?? $row['price'] ?? null, 
            //     'regular_price'    => $row['price'] ?? null, 
            //     'sale_price'    => $row['sale_price'] ?? null, 
            //     'product_type'    => $row['product_type'], 
            //     'stock_local'    => $row['stock_local'] ?? null, 
            //     'stock_proveedor'    => $row['stock_proveedor'] ?? $row['stock_del_proveedor'] ?? $row['stock_proveedor_acf'] ?? null, 
            //     'precio_de_costo'    => $row['precio_de_costo'] ?? null, 
            //     'precio_de_transporte'    => $row['precio_de_transporte'] ?? null, 
            //     '_francia_price'    => $row['francia_price'] ?? null, 
            //     '_francia_regular_price'    => $row['francia_regular_price'] ?? null, 
            //     '_francia_sale_price'    => $row['francia_sale_price'] ?? null, 
            //     '_portugal_price'    => $row['portugal_price'] ?? null, 
            //     '_portugal_regular_price'    => $row['portugal_regular_price'] ?? null, 
            //     '_portugal_sale_price'    => $row['portugal_sale_price'] ?? null, 
            //     '_dinamarca_price'    => $row['dinamarca_price'] ?? null, 
            //     '_dinamarca_regular_price'    => $row['dinamarca_regular_price'] ?? null, 
            //     '_dinamarca_sale_price'    => $row['dinamarca_sale_price'] ?? null, 
            //     '_irlanda_price'    => $row['irlanda_price'] ?? null, 
            //     '_irlanda_regular_price'    => $row['irlanda_regular_price'] ?? null, 
            //     '_irlanda_sale_price'    => $row['irlanda_sale_price'] ?? null, 
            //     '_belgica_price'    => $row['belgica_price'] ?? null, 
            //     '_belgica_regular_price'    => $row['belgica_regular_price'] ?? null, 
            //     '_belgica_sale_price'    => $row['belgica_sale_price'] ?? null, 
            //     'imported'    => $row['actualizado'] ?? 0,
            // ]);

            // if ($row['imagen']) {
                // $product = new Product;
                // $product->addMediaFromUrl($row['imagen'])->toMediaCollection('featured_image');
                // $product->name = "Davison";
                // $product->save();
            // }

        }
    }
}
