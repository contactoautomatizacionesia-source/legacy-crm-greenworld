<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\DeliveryDateBrand;
use App\Models\SuppliersBrands;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuppliersBrandsController extends Controller
{
   /**
    * 
    *
    */
   public function getSupplierBrand($brandId){
      $suppliersBrands = SuppliersBrands::where('brand_id', '=', $brandId)->get();

      return response()->json($suppliersBrands);
   }

   public function marcaSulplidores($idSuplidor)
   {
      $marcas = DB::table('suppliers_brands')
         ->join('brands', 'brands.id', '=', 'suppliers_brands.brand_id')
         ->leftJoin('delivery_date_brands', function($join){
               $join->on('delivery_date_brands.brand_id','=','suppliers_brands.brand_id')
                  ->on('suppliers_brands.supplier_id', '=','delivery_date_brands.supplier_id');
         })
         ->leftJoin('countries','countries.id','=','delivery_date_brands.country')
         ->where('suppliers_brands.supplier_id', '=', $idSuplidor)
         ->select('suppliers_brands.id AS id', 'suppliers_brands.brand_id AS brand_id', 'suppliers_brands.supplier_id AS supplier_id', 'brands.name AS name',
                  'slug','countries.name AS country', 'countries.id AS country_id', 'delivery_day', 'end_delivery_day', 'delivery_day_2', 'end_delivery_day_2',
                  'delivery_day_3', 'end_delivery_day_3', 'restriction', 'shipping_information', 'visible')
         ->get();
      return $marcas;
   }

    public function addMarcaSulplidores(Request $request, $idSuplidor, $idMarca)
    {

        $marca = new SuppliersBrands();
        $marca->brand_id = $idMarca;
        $marca->supplier_id = $idSuplidor;
        $marca->save();

        $idDelNuevoRegistro = $marca->id;

        // $marcas =  $this->marcaSulplidores($idSuplidor);
        // return $marcas;
        return response()->json([
            'message' => 'Marca agregada con éxito',
            'id' => $idDelNuevoRegistro
        ]);
    }
    public function deleteMarcaSulplidores($idSuplidorMarca)
    {
        $marca = SuppliersBrands::find($idSuplidorMarca);
        $marca->delete();

        // return response()->json(['message' => $idSupplierBrand]);

        // $marcas = $marcas = $this->marcaSulplidores($idSuplidor);
        // return $marcas;
    }

   public function getDetalleMarca($brandId){
      $marca = DeliveryDateBrand::where('brand_id', '=', $brandId)->first();
      if ($marca){
         $country = Country::find($marca->country);
         return [
               'id' => $marca->id,
               'brand_id' => $marca->brand_id,
               'supplier_id' => $marca->supplier_id,
               'country_id' => $marca->country,
               'country' => $country->name,
               'delivery_day' => $marca->delivery_day,
               'end_delivery_day' => $marca->end_delivery_day,
               'delivery_day_2' => $marca->delivery_day_2,
               'end_delivery_day_2' => $marca->end_delivery_day_2,
               'delivery_day_3' => $marca->delivery_day_3,
               'end_delivery_day_3' => $marca->end_delivery_day_3,
               'shipping_information' => $marca->shipping_information,
               'visible' => $marca->visible,
               'restriction' => $marca->restriction,
         ];
      }else{
         return [
               'id' => '',
               'brand_id' => '',
               'supplier_id' => '',
               'country_id' => '',
               'country' => '',
               'delivery_day' => '',
               'end_delivery_day' => '',
               'delivery_day_2' => '',
               'end_delivery_day_2' => '',
               'delivery_day_3' => '',
               'end_delivery_day_3' => '',
               'shipping_information' => '',
               'visible' => '',
               'restriction' => '',
         ];
      }
   }

    public function updateMarcaSulplidores(Request $request){
        $data = $request->json()->all();
        $idSupplierBrand = $data['idSupplierBrand'];
        $supplier_id = $data['supplier_id'];
        $brand_id = $data['brand_id'];
        $country = $data['country'];
        $delivery_day = $data['delivery_day'];
        $end_delivery_day = $data['end_delivery_day'];
        $delivery_day_2 = $data['delivery_day_2'];
        $end_delivery_day_2 = $data['end_delivery_day_2'];
        $delivery_day_3 = $data['delivery_day_3'];
        $end_delivery_day_3 = $data['end_delivery_day_3'];
        $shipping_information = $data['shipping_information'];
        $restriction = $data['restriction'];
        $visible = $data['visible'];

        $marca = SuppliersBrands::where('id', $idSupplierBrand)->first();
        $marca->supplier_id = $supplier_id;
        $marca->brand_id = $brand_id;
        $marca->country = $country;
        $marca->delivery_day = $delivery_day;
        $marca->end_delivery_day = $end_delivery_day;
        $marca->delivery_day_2 = $delivery_day_2;
        $marca->end_delivery_day_2 = $end_delivery_day_2;
        $marca->delivery_day_3 = $delivery_day_3;
        $marca->end_delivery_day_3 = $end_delivery_day_3;
        $marca->shipping_information = $shipping_information;
        $marca->restrictions = $restriction;
        $marca->visible = $visible;
        $marca->save();

        return response()->json(['mensaje' => $data]);
    }

    public function updateAllMarcaSuplidores(Request $request) {
        // Obtén los datos del formulario enviado como JSON
        $datos = $request->json()->all();

        // Procesa y guarda los datos en la base de datos o realiza las acciones necesarias
        // Ejemplo: Guardar los datos en una tabla llamada "tu_tabla"
        foreach ($datos as $dato) {
            SuppliersBrands::where('id', $dato['sb_id'])->update([
                'country' => $dato['country'],
                'delivery_day' => $dato['delivery_date'],
                'end_delivery_day' => $dato['end_delivery_day'],
                'delivery_day_2' => $dato['delivery_day_2'],
                'end_delivery_day_2' => $dato['end_delivery_day_2'],
                'delivery_day_3' => $dato['delivery_day_3'],
                'end_delivery_day_3' => $dato['end_delivery_day_3'],
                'shipping_information' => $dato['shipping_information'],
                'restrictions' => $dato['restrictions'],
                'visible' => $dato['visible'],
            ]);
        }

        return response()->json(['message' => $datos]);
    }
}
