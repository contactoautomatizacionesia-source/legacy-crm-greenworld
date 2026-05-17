<?php

namespace App\Http\Controllers;

use App\Models\ExportLog;
use App\Models\ExportConfig;
use App\Models\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class ExportController extends Controller
{

   public function index(Request $request)
   {
      $log = ExportLog::where("type", $request->type)->paginate(12);
      if( $request->type==="Productos" ) $valor = "products"; else $valor = "orders";

      return view("exports_log.{$valor}", [
         "orders_log" => $log
      ]);
   }

   public function json(Request $request)
   {
      $log = ExportLog::where("type", $request->type)->get();

      return response()->json([ 
         "data" => json_decode($log, true)
      ]);
   }

   public function config(Request $request)
   {
      $product_columns = [
         ['column' => 'name', 'name' => 'Nombre del producto'],
         ['column' => 'supplier_id', 'name' => 'Id del proveedor'],
         ['column' => 'brand_id', 'name' => 'Id de la marca'],
         ['column' => 'sku', 'name' => 'Sku del producto'],
         // ['column' => 'price', 'name' => 'Precio'],
         ['column' => 'internal_data', 'name' => 'Datos internos'],
         ['column' => 'dimensions', 'name' => 'Dimenciones'],
         ['column' => 'status', 'name' => 'Estatus'],
         ['column' => 'short_description', 'name' => 'Descripción corta del producto'],
         ['column' => 'description', 'name' => 'Descripción del producto'],
         ['column' => 'tax_class', 'name' => 'Clase del impuesto'],
         ['column' => 'tags_id', 'name' => 'Id de las etiquetas'],
         ['column' => 'categories_id', 'name' => 'Id de la categoria'],
         ['column' => 'attributes', 'name' => 'Attributos'],
         ['column' => 'product_type', 'name' => 'Tipo de producto'],
         ['column' => 'images', 'name' => 'Imagenes'],
         ['column' => 'pdfs', 'name' => 'Pdfs'],
         ['column' => 'related_ids', 'name' => 'Identificadores relacionados'],
         ['column' => 'additional_id', 'name' => 'Id de columnas adicionales'],
         ['column' => 'user_id', 'name' => 'Id del usuario'],
         ['column' => 'weight', 'name' => 'Peso'],
         ['column' => 'publish', 'name' => 'Publicado'],
         ['column' => 'shipping_class', 'name' => 'Clase del envío'],
         ['column' => 'translate_status', 'name' => 'Estatus de traducción']
      ];

      $brand_columns = [
         ['column' => 'name', 'name' => 'Nombre de la marca'],
         ['column' => 'slug', 'name' => 'Slug de la marca'],
         ['column' => 'publish', 'name' => 'Marca publicado']
      ];

      $supplier_columns = [
         ['column' => 'name', 'name' => 'Nombre proveedor'],
         ['column' => 'slug', 'name' => 'Slug proveedor'], 
         ['column' => 'supplier_editor', 'name' => 'Editor del proveedor'],
         ['column' => 'publish', 'name' => 'Proveedor publicado'],
      ];
   
      $variation_columns = [
         ['column' => 'parent_sku', 'name' => 'Sku producto padre variación'],
         ['column' => 'sku', 'name' => 'Sku variación'],
         ['column' => 'name', 'name' => 'Nombre'],
         ['column' => 'short_description', 'name' => 'Descripción corta variación'],
         ['column' => 'description', 'name' => 'Descripción variación'],
         ['column' => 'inventory_id', 'name' => 'Id del inventario'],
         ['column' => 'images', 'name' => 'Imagenes de la variación'],
         ['column' => 'attributes', 'name' => 'Attributos variación'],
         ['column' => 'variations', 'name' => 'Variaciones'],
         ['column' => 'additional_id', 'name' => 'Id columnas adicionales variación '],
         ['column' => 'weight', 'name' => 'Peso variación'],
         ['column' => 'shipping_class', 'name' => 'Clase de envío'],
         ['column' => 'internal_data', 'name' => 'Datos internos'],
         ['column' => 'dimensions', 'name' => 'Dimenciones'],
         ['column' => 'tax_class', 'name' => 'Clase de impuesto'],
         ['column' => 'publish', 'name' => 'Variación publicado'],
      ];

      $inventory_columns = [
         ['column' => 'parent_id', 'name' => 'Id del producto padre inventario'],
         ['column' => 'parent_sku', 'name' => 'Sku producto padre inventario'],
         ['column' => 'sku', 'name' => 'Sku inventario'],
         ['column' => 'name', 'name' => 'Nombre inventario'],
         ['column' => 'price', 'name' => 'Precio inventario'],
         ['column' => 'regular_price', 'name' => 'Precio de venta'],
         ['column' => 'sale_price', 'name' => 'Precio de oferta'],
         ['column' => 'precio_de_costo', 'name' => 'Precio de costo'],
         ['column' => 'precio_de_costo_int', 'name' => 'Precio de costo internacional'],
         ['column' => 'precio_de_costo_oferta', 'name' => 'Precio de costo oferta'],
         ['column' => 'gastos_de_gestion', 'name' => 'Gastos de gestion'],
         ['column' => 'precio_de_transporte', 'name' => 'Precio de transporte'],
         ['column' => 'referencia', 'name' => 'Referencia'],
         ['column' => '_francia_price', 'name' => 'Precio Francia'],
         ['column' => '_francia_regular_price', 'name' => 'Precio de venta Francia'],
         ['column' => '_francia_sale_price', 'name' => 'Precio de oferta Francia'],
         ['column' => '_portugal_price', 'name' => 'Precio portugal'],
         ['column' => '_portugal_regular_price', 'name' => 'Precio de venta Portugal'],
         ['column' => '_portugal_sale_price', 'name' => 'Precio de oferta Portugal'],
         ['column' => '_belgica_price', 'name' => 'Precio Belgica'],
         ['column' => '_belgica_regular_price', 'name' => 'Precio de venta Belgica'],
         ['column' => '_belgica_sale_price', 'name' => 'Precio de oferta Belgica'],
         ['column' => '_dinamarca_price', 'name' => 'Precio Dinamarca'],
         ['column' => '_dinamarca_regular_price', 'name' => 'Precio de venta Dinamarca'],
         ['column' => '_dinamarca_sale_price', 'name' => 'Precio de oferta Dinamarca'],
         ['column' => '_irlanda_price', 'name' => 'Precio Irlanda'],
         ['column' => '_irlanda_regular_price', 'name' => 'Precio de venta Irlanda'],
         ['column' => '_irlanda_sale_price', 'name' => 'Precio de oferta Irlanda'],
         ['column' => 'problem_price', 'name' => 'Problema de precios'],
         ['column' => 'restrictions', 'name' => 'Restricciones']
      ];
 
      $additional_field_columns = [
         ['column' => 'brand', 'name' => 'Marca adicional'],
         ['column' => 'sku', 'name' => 'Sku adicional'],
         ['column' => 'product_type', 'name' => 'Tipo de producto adicional'],
         ['column' => 'barcode', 'name' => 'Código de barras'],
         ['column' => 'supplier', 'name' => 'Proveedor adicional'],
         ['column' => 'internal_id', 'name' => 'Id de los datos internos'],
         ['column' => 'cash_on_delivery', 'name' => 'Pago contra reembolso'],
         ['column' => 'iva', 'name' => 'IVA'],
         ['column' => 'volume', 'name' => 'Volumen'],
         ['column' => 'reference', 'name' => 'Referencia'],
         ['column' => 'min_amount', 'name' => 'Cantidad mínima'],
         ['column' => 'multiple', 'name' => 'Múltiple'],
         ['column' => 'stock_local', 'name' => 'Stock local'],
         ['column' => 'supplier_stock', 'name' => 'Stock del proveedor'],
         ['column' => 'supplier_purchase_units', 'name' => 'Unidades compra proveedor'],
         ['column' => 'date_prox_stock', 'name' => 'Fecha próximo stock'],
         ['column' => 'delivery_place_out_stock', 'name' => 'Lugar de entrega'],
         ['column' => 'prox_stock', 'name' => 'Próximo stock'],
         ['column' => 'type_management_stock', 'name' => 'Tipo de gestión de stock']
      ];

      $exportConfig = ExportConfig::where("type", "products")->first();
      if( isset($exportConfig) ){
         $export_config = [
            'type' => $exportConfig->type,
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

      return view("exports_log.config", [
         "export_config" => $export_config,
         "product_columns" => $product_columns,
         "brand_columns" => $brand_columns,
         "supplier_columns" => $supplier_columns,
         "variation_columns" => $variation_columns,
         "inventory_columns" => $inventory_columns,
         "additional_field_columns" => $additional_field_columns
      ]);
   }

   public function exportProducts(Request $request)
   {
      $product_name = $request->get('filter_name');
      $product_sku = $request->get('search_sku');
      $product_barcode = $request->get('filter_bar_code');
      $product_reference = $request->get('reference');
      $product_supplier = $request->get('filter_supplier');
      $product_brand = $request->get('product_brand');
      $product_publish = $request->get('publish');
      $problem_prices = $request->get('problem_prices');

      $productsJoin = Product::latest()
         ->select(
            DB::raw('DISTINCT products.*'),
            'suppliers.id as supplier_id',
            'suppliers.name as supplier_name',
            'brands.id as brand_id',
            'brands.name as brand_name',
            DB::raw("if ( products.product_type = 'variable', additional_fields.reference, saddfield.reference ) as additional_reference"),
            DB::raw("if ( products.product_type = 'variable', additional_fields.barcode, saddfield.barcode ) as additional_barcode"),
            DB::raw("if ( products.product_type = 'variable', inventories.problem_price, sinv.problem_price ) as problem_price")
         )
         ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
         ->join('brands', 'brands.id', '=', 'products.brand_id')
         ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
         ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
         ->leftJoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id')
         ->leftJoin('inventories as sinv', 'sinv.id', '=', 'products.sku')
         ->leftJoin('additional_fields as saddfield', 'saddfield.id', '=', 'products.additional_id')
         ->where(function ($query) use ($product_sku) {
            $query->where('products.sku', 'LIKE', "%$product_sku%")
               ->orWhere('variations.sku', 'LIKE', "%$product_sku%");
         })
         ->where(DB::raw('COALESCE(products.name, 0)'), 'LIKE', "%$product_name%")
         ->where(DB::raw('COALESCE(products.publish, 0)'), 'LIKE', "%$product_publish%")
         ->where(DB::raw('COALESCE(additional_fields.barcode, 0)'), 'LIKE', "%$product_barcode%")
         ->where(DB::raw('COALESCE(suppliers.name, 0)'), 'LIKE', "%$product_supplier%")
         ->where(DB::raw('COALESCE(inventories.problem_price, 0)'), 'LIKE', "%$problem_prices%")
         ->where(DB::raw('COALESCE(additional_fields.reference, 0)'), 'LIKE', "%$product_reference%")
         ->where('suppliers.name', 'LIKE', "%$product_supplier%")
         ->where('brands.name', 'LIKE', "%$product_brand%")
         ->groupBy('products.sku')
         ->get();

      $date = Carbon::now()->format('Y') . '/' . Carbon::now()->format('m');

      $baseFileName = "Exportacion De Productos " .  Carbon::now()->format('Y') . "-" . Carbon::now()->format('m') . "-" . Carbon::now()->format('d');
      $fileName = $baseFileName . ".xlsx";
      $counter = 1;

      while (Storage::disk('public')->exists("exports/products/{$fileName}")) {
         $fileName = $baseFileName . '-' . $counter . ".xlsx";
         $counter++;
      }

      $filePath = 'public/exports/products/' . $fileName;

      // Guardar el archivo exportado en la carpeta temporal
      $exportPath = 'app/temp/' . $fileName;
      Excel::store(new ProductsExport($productsJoin), $exportPath);

      // Mover el archivo a la carpeta destino
      Storage::move($exportPath, $filePath);

      $export_log = new ExportLog;
      $export_log->type = "Productos";
      $export_log->file_name = $fileName;
      $export_log->quantity = count($productsJoin);
      $export_log->save();

      return Storage::download($filePath, $fileName);
      return response()->download(storage_path($fileName));
   }

   public function save(Request $request)
   {
      $product = [];
      $supplier = [];
      $brand = [];
      $variation = [];
      $inventory = [];
      $additionalField = [];

      if( count($request->column_product_columns)>0 && $request->check_product_columns!==null ){
         foreach( $request->column_product_columns as $key => $column ){
            if( array_search($column, $request->check_product_columns)!==false ){
               array_push($product, ["column" => $column, "name" => $request->name_product_columns[$key]]);
            }
         }
      }
      if( count($request->column_supplier_columns)>0 && $request->check_supplier_columns!==null ){
         foreach( $request->column_supplier_columns as $key => $column ){
            if( array_search($column, $request->check_supplier_columns)!==false ){
               array_push($supplier, ["column" => $column, "name" => $request->name_supplier_columns[$key]]);
            }
         }
      }
      if( count($request->column_brand_columns)>0 && $request->check_brand_columns!==null ){
         foreach( $request->column_brand_columns as $key => $column ){
            if( array_search($column, $request->check_brand_columns)!==false ){
               array_push($brand, ["column" => $column, "name" => $request->name_brand_columns[$key]]);
            }
         }
      }
      if( count($request->column_variation_columns)>0 && $request->check_variation_columns!==null ){
         foreach( $request->column_variation_columns as $key => $column ){
            if( array_search($column, $request->check_variation_columns)!==false ){
               array_push($variation, ["column" => $column, "name" => $request->name_variation_columns[$key]]);
            }
         }
      }
      if( count($request->column_inventory_columns)>0 && $request->check_inventory_columns!==null ){
         foreach( $request->column_inventory_columns as $key => $column ){
            if( array_search($column, $request->check_inventory_columns)!==false ){
               array_push($inventory, ["column" => $column, "name" => $request->name_inventory_columns[$key]]);
            }
         }
      }
      if( count($request->column_additionalfield_columns)>0 && $request->check_additionalfield_columns!==null ){
         foreach( $request->column_additionalfield_columns as $key => $column ){
            if( array_search($column, $request->check_additionalfield_columns)!==false ){
               array_push($additionalField, ["column" => $column, "name" => $request->name_additionalfield_columns[$key]]);
            }
         }
      }

      ExportConfig::updateOrCreate([
         'type' => $request->type,
      ],[
         'type' => $request->type,
         'product' => json_encode($product),
         'supplier' => json_encode($supplier),
         'brand' => json_encode($brand),
         'variation' => json_encode($variation),
         'inventory' => json_encode($inventory),
         'additional_fields' => json_encode($additionalField),
      ]);

      return redirect('/exports/config');
   }

}
