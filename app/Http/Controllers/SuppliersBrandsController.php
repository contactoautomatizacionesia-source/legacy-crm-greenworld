<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuppliersBrands;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BrandsBySuppliers;
use Illuminate\Support\Facades\DB;

class SuppliersBrandsController extends Controller
{
   /**
    * updateSupplierBrands
    */
   public function get(Request $request)
   {
      $data = $request->validate([
         'supplier_id' => 'required',
         'brand_id' => 'required'
      ]);

      $response = SuppliersBrands::latest()
         ->select("suppliers_brands.*", "countries.name as nameCountry")
         ->where("suppliers_brands.supplier_id", $data['supplier_id'])
         ->leftJoin("countries", DB::raw("countries.code collate UTF8MB4_SPANISH_CI"), "=", "suppliers_brands.country")
         ->where("suppliers_brands.brand_id", $data['brand_id'])
         ->paginate();

      return response()->json([
         'data' => $response,
         'message' => 'Marcas actualizadas correctamente'
      ]);
   }
 
   /**
    * updateSupplierBrands
    */
   public function updateMarcaSulplidores(Request $request)
   {
      $data = $request->validate([
         'marcas' => 'required',
      ]);

      foreach ($data['marcas'] as $marcaData) {
         $marca = SuppliersBrands::find($marcaData['brand_id']);
         if ($marca) {
            $marca->update($marcaData);
         }
      }

      return response()->json(['message' => 'Marcas actualizadas correctamente']);
   }

   /**
    * importSupplierBrands
    */
   public function importSupplierBrands(Request $request)
   {
      $file = $request->file('fileImport');
      Excel::import(new BrandsBySuppliers, $file);

      return redirect()->route('brands.index');
   }

   /**
    * 
    *
    */
   public function getSupplierBrand($brandId){
      $suppliersBrands = SuppliersBrands::where('brand_id', '=', $brandId)->get();

      return response()->json($suppliersBrands);
   }

}
