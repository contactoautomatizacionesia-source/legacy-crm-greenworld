<?php

namespace App\Exports;

use App\Models\ExportConfig;

use Illuminate\Contracts\View\View;

use Maatwebsite\Excel\Concerns\FromView;

class ProductsExport implements FromView
{
   /**
   * @return \Illuminate\Support\Collection
   */

   public $productsJoin = null;

   public function __construct($productsJoin)
   {
      $this->productsJoin = json_decode($productsJoin, true);
   }

   public function view(): View
   {
      $exportConfig = ExportConfig::where("type", "products")->first();

      if( isset($exportConfig) ){
         $export_config = [
            'product' => json_decode($exportConfig->product, true),
            'supplier' => json_decode($exportConfig->supplier, true),
            'brand' => json_decode($exportConfig->brand, true),
            'variation' => json_decode($exportConfig->variation, true),
            'inventory' => json_decode($exportConfig->inventory, true),
            'additionalFields' => json_decode($exportConfig->additional_fields, true)   
         ];
      } else {
         $export_config = [
            'product' => [],
            'supplier' => [],
            'brand' => [],
            'variation' => [],
            'inventory' => [],
            'additionalFields' => []
         ];
      }

      return view('exports.productsExport', [
         'productsJoin' => $this->productsJoin, 
         'export_config' => $export_config
      ]);
   }
}
