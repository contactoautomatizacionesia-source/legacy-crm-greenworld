<?php

namespace App\Imports;

use Illuminate\Support\Collection;

use App\Models\Brand;
use App\Models\Supplier;
use App\Models\SuppliersBrands;
use App\Models\Country;
use App\Models\LogisticsGroup;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;

class BrandsBySuppliers implements ToModel, WithHeadingRow
{
   /**
    * @param Collection $collection
    */
   public function model(array $row)
   {
      try {
         $restrictions = $row['restricciones'];
         $restriccionesArray = explode(", ", $restrictions);
         $restriccionesJson = json_encode($restriccionesArray);

         $brand = Brand::where('name', $row['marca'])->first();
         $supplier = Supplier::where('name', $row['proveedor'])->first();
         $country = Country::where('code', $row['pais'])->first();
         
         if ($row['grupo_logistico'] === null || $row['grupo_logistico'] === '') {
            $logisticsGroup = 1;
         } else {
            $logisticsGroup = LogisticsGroup::where('name', trim($row['grupo_logistico']))->first();
         }

         if (isset($brand)) {
            $brand->logistic_group = isset($logisticsGroup) ? $logisticsGroup->id : 1;
            $brand->save();
         }

         if (is_null($brand) || is_null($supplier) || is_null($country)) {
            $error = "error";
         }

         return SuppliersBrands::updateOrCreate(
            [
               'brand_id' => strval($brand->id),
               'supplier_id' => strval($supplier->id),
               'country' => $country->code,
            ],[
               'delivery_day' => $row['delivery_day'],
               'end_delivery_day' => $row['end_delivery_day'],
               'delivery_day_2' => $row['delivery_day_2'],
               'end_delivery_day_2' => $row['end_delivery_day_2'],
               'delivery_day_3' => $row['delivery_day_3'],
               'end_delivery_day_3' => $row['end_delivery_day_3'],
               'shipping_information' => mb_convert_encoding($row['shipping_information'], "UTF-8"),
               'restrictions' => $restriccionesJson,
            ]
         );
      } catch (\Exception $e) {
         return null;
      }
   }

}