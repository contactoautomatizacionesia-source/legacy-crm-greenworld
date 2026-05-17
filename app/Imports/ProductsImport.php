<?php namespace App\Imports;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;

use App\Models\Supplier;
use App\Models\Brand;
use App\Models\Tag;
use App\Models\AdditionalField;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\Categories;
use App\Models\Variation;
use App\Models\ProductImport;

use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;

use Exception;

HeadingRowFormatter::default('none');

class ProductsImport extends Exception implements ToCollection, WithHeadingRow
{
   public $tags_id = [];
   public $product_categories_id = [];
   public $attributes = [];
   public $attributes_value = [];
   public $variations = [];
   public $variations_values = [];
   public $product_status = [];
   // log.
   public $productImportLog = [];
   
   public function collection(Collection $rows)
   {
      ini_set('max_execution_time', 1200);

      $prod_sku = "";
      $status = 1;
      $report = "";

      $res_tag = null;
      $res_categories = null;
      $res_supplier = null;
      $res_brand = null;
      $res_additionalField = null;
      $res_product = null;
      $res_inventory = null;
      $res_variation = null;

      $i = 2;

      foreach ($rows as $row) 
      {
         try 
         {
            $prod_sku = $row[$_POST['sku']];

               if (isset($row[$_POST['sku']])) 
               {
                  // Importacion Relacion TAGS
                  if (isset($_POST['etiquetas'])) {
                     if ($row[$_POST['etiquetas']]) {
                        $product_tags = explode(",", $row[$_POST['etiquetas']]);
                        foreach ($product_tags as $product_tag) {
                           Tag::updateOrCreate(
                              [
                                 'name' => $product_tag
                              ],
                              [
                                 'name'    => $product_tag,
                                 'slug'    => Str::slug($product_tag),
                                 'publish'    => 1,
                              ]
                           );
                           $get_product_tag = Tag::where(['name' => $product_tag])->first();
                           $this->tags_id[] = $get_product_tag->id;
                           $res_tag = json_encode($get_product_tag);
                        }
                     }
                  }

                  if (isset($_POST['categoria'])) {
                     if ($row[$_POST['categoria']]) {
                        $clearCategory_1 = str_replace("|| ", "||", $row[$_POST['categoria']]);
                        $product_categories = explode("||", str_replace(" ||", "||", $clearCategory_1));
                        foreach ($product_categories as $product_category) {
                           $sub_categories = explode("|", $product_category);
                           foreach ($sub_categories as $sub_category) {
                              $get_product_category = Categories::updateOrCreate(
                                 [
                                    'name' => $sub_category
                                 ],
                                 [
                                    'name' => $sub_category,
                                    'slug' => Str::slug($sub_category),
                                 ]
                              );
                              $this->product_categories_id[] = $get_product_category->id;
                              $res_categories = $get_product_category->id;
                           }
                        }
                     }
                  }

                  if (isset($_POST['proveedor'])) {
                     if ($row[$_POST['proveedor']]) {
                        $res_supplier = Supplier::updateOrCreate(
                           [
                              'name' => $row[$_POST['proveedor']]
                           ],
                           [
                              'name'    => $row[$_POST['proveedor']],
                              'slug'    => Str::slug($row[$_POST['proveedor']]),
                              'publish'    => 1,
                           ]
                        );
                        $res_supplier = $res_supplier->id;
                     }
                  }
                  
                  if (isset($_POST['marca'])) {
                     if ($row[$_POST['marca']]) {
                        $res_brand = Brand::updateOrCreate(
                           [
                              'name' => $row[$_POST['marca']]
                           ],
                           [
                              'name'    => $row[$_POST['marca']],
                              'slug'    => Str::slug($row[$_POST['marca']]),
                              'publish'    => 1,
                           ]
                        );
                        $res_brand = $res_brand->id;
                     }
                  }

                  $contrareembolso = 0;
                  if( isset($_POST['contrareembolso']) ){
                     if( strtolower($row[$_POST['contrareembolso']])==="si" ) $contrareembolso = 1;
                     if( strtolower($row[$_POST['contrareembolso']])==="no" ) $contrareembolso = 0;
                  } else {
                     $contrareembolso = 1;
                  }

                  $additionalField = AdditionalField::where("sku", $row[$_POST['sku']])->first();
                  $res_additionalField = AdditionalField::updateOrCreate(
                     [
                        'sku' => $row[$_POST['sku']]
                     ],
                     [
                        'sku' => $row[$_POST['sku']],
                        'internal_id' => null,
                        'delivery_place_out_stock' => isset($_POST['dp_out_stock']) ? $row[$_POST['dp_out_stock']] : ($additionalField ? $additionalField->delivery_place_out_stock : null),
                        'reference' => isset($_POST['referencia']) ? $row[$_POST['referencia']] : ($additionalField ? $additionalField->reference : null),
                        'barcode' => isset($_POST['codigo_barras']) ? $row[$_POST['codigo_barras']] : ($additionalField ? $additionalField->barcode : null),
                        'stock_local' => isset($_POST['stock']) ? (isset($row[$_POST['stock']]) ? $row[$_POST['stock']] : 0) : ($additionalField ? $additionalField->stock_local : 0),
                        'supplier_stock' => isset($_POST['stock_proveedor']) ? (isset($row[$_POST['stock_proveedor']]) ? $row[$_POST['stock_proveedor']] : 0) : ($additionalField ? $additionalField->supplier_stock : 0),
                        'date_prox_stock' => isset($_POST['fecha_proxima_entrada_stock']) ? $row[$_POST['fecha_proxima_entrada_stock']] : ($additionalField ? $additionalField->date_prox_stock : null),
                        'delivery_place_out_stock' => isset($_POST['plazo_entrega_sin_stock']) ? $row[$_POST['plazo_entrega_sin_stock']] : ($additionalField ? $additionalField->delivery_place_out_stock : null),
                        'supplier_purchase_units' => isset($_POST['supplier_purchase_units']) ? $row[$_POST['supplier_purchase_units']] : ($additionalField ? $additionalField->supplier_purchase_units : null),
                        'cash_on_delivery' => $contrareembolso,
                        'iva' => isset($_POST['iva']) ? $row[$_POST['iva']] : ($additionalField ? $additionalField->iva : 21), 
                        'volume' => isset($_POST['volumen']) ? $row[$_POST['volumen']] : ($additionalField ? $additionalField->volume : null),
                        'type_management_stock' => isset($_POST['tipo_gestion_stock']) ? $row[$_POST['tipo_gestion_stock']] : ($additionalField ? $additionalField->type_management_stock : null),
                        'min_amount' => isset($_POST['min_amount']) ? $row[$_POST['min_amount']] : null,
                        'multiple' => isset($_POST['multiple']) ? $row[$_POST['multiple']] : null
                     ]
                  );
                  $res_additionalField = $res_additionalField->id;

                  if (isset($_POST['tipo']) && isset($_POST['attributes'])) {
                     if ($row[$_POST['tipo']] != "variable") {
                        foreach ($_POST['attributes'] as $key => $attr) {
                           $attribute = Attribute::where(['slug' => $attr])->first();
                           if ($row[$_POST[$attr]]) {
                              $this->attributes_value = [];
                              $this->attributes_value[] = [$row[$_POST[$attr]]];
                              AttributeValue::updateOrCreate(
                                 [
                                    'value' => $row[$_POST[$attr]]
                                 ],[
                                    'attribute_id'    => $attribute->id,
                                    'value'    => $row[$_POST[$attr]],
                                 ]
                              );
                              $this->attributes[] = [
                                 'id' => $attribute->id,
                                 'name' => $attribute->name,
                                 'value' => $this->attributes_value,
                              ];
                           }
                        }
                     }
                  }

                  if (isset($_POST['tipo']) && $row[$_POST['tipo']] != "variation") 
                  {
                     $product = Product::where("sku", $row[$_POST['sku']])->first();

                     $internalData = [];
                     $dimensions = [];

                     // Obtener los valores de internal_label y internal_values del Excel
                     $internalLabels = isset($_POST['internal_label']) ? $row[$_POST['internal_label']] : null;
                     $internalValues = isset($_POST['internal_value']) ? $row[$_POST['internal_value']] : null;

                     if (!empty($internalLabels) && !empty($internalValues)) {
                        // Convertir las cadenas de internal_label y internal_values en arrays
                        $labels = explode("|", $internalLabels);
                        $values = explode("|", $internalValues);
                        // Crear un array asociativo con internal_label como clave y internal_values como valor
                        $internalData = array_combine($labels, $values);
                        $internalDataJson = json_encode(['internal_data' => $internalData]);
                     }

                     $dimensions = [
                        "longitud" => isset($_POST['longitud']) ? $row[$_POST['longitud']] : null,
                        "anchura" => isset($_POST['anchura']) ? $row[$_POST['anchura']] : null,
                        "altura" => isset($_POST['altura']) ? $row[$_POST['altura']] : null
                     ];

                     $dimensions = json_encode($dimensions);

                     $restricciones = isset($_POST['restriccion_venta']) ? $row[$_POST['restriccion_venta']] : null;
                     $restriccionesArray = explode(", ", $restricciones);
                     $restriccionesJson = json_encode($restriccionesArray);

                     $publish = 0;
                     if(isset($_POST['publish'])) {
                        if($row[$_POST['publish']]==="1" || $row[$_POST['publish']]==="Si") {
                           $publish = 1;
                        } elseif($row[$_POST['publish']]==="0" || $row[$_POST['publish']]==="No") {
                           $publish = 0;
                        }
                     } else {
                        if( $product ) $publish = $product->publish; else $publish = 0;
                     }

                     $product_create = Product::updateOrCreate(
                        [
                           'sku' => $row[$_POST['sku']]
                        ],[
                           'sku'    => $row[$_POST['sku']],
                           'supplier_id' => isset($_POST['proveedor']) ? Supplier::where("name", $row[$_POST['proveedor']])->first()->id : ($product ? $product->supplier_id : 29),
                           'brand_id' => isset($_POST['marca']) ? Brand::where("name", $row[$_POST['marca']])->first()->id : ($product ? $product->brand_id : 33),
                           'additional_id' => isset($_POST['sku']) ? AdditionalField::where("sku", $row[$_POST['sku']])->first()->id : $product->additional_id,
                           'tags_id' => count($this->tags_id) > 0 ? json_encode($this->tags_id) : ($product ? $product->tags_id : "[]"),
                           'product_type'    => $row[$_POST['tipo']] ?? null,
                           'name'    => isset($_POST['nombre_producto']) ? $row[$_POST['nombre_producto']] : ($product ? $product->name : null),
                           'short_description'    => isset($_POST['descripcion_corta']) ? $row[$_POST['descripcion_corta']] : ($product ? $product->short_description : null),
                           'description'    => isset($_POST['descripcion']) ? $row[$_POST['descripcion']] : ($product ? $product->description : null),
                           'images'    => isset($_POST['imagen']) ? $row[$_POST['imagen']] : ($product ? $product->images : null),
                           'weight'    => isset($_POST['peso']) ? $row[$_POST['peso']] : ($product ? $product->weight : null),
                           'shipping_class'    => isset($_POST['shipping_class']) ? $row[$_POST['shipping_class']] : ($product ? $product->shipping_class : null),
                           'tax_class'    => isset($_POST['iva']) ? $row[$_POST['iva']] : ($product ? $product->tax_class : null),
                           'categories_id'    => count($this->product_categories_id) > 0 ? json_encode($this->product_categories_id) : ($product ? $product->categories_id : []),
                           'user_id'    => Auth::user()->id,
                           'attributes'    => $this->attributes ? json_encode($this->attributes) : ($product ? $product->attributes : "[]"),
                           'publish'    => $publish,
                           'internal_data' => isset($internalDataJson) ? '[' . $internalDataJson . ']' : [],
                           'dimensions' => isset($dimensions) ? '[' . $dimensions . ']' : '[]',
                           'translate_status' => 0,
                        ]
                     );

                     $res_product = $product_create->id;
                  }
                  
                  $inventoryProduct = Inventory::where("sku", $row[$_POST['sku']])->first();
                  $res_inventory = Inventory::updateOrCreate(
                     [
                        'sku' => $row[$_POST['sku']]
                     ],[
                        'sku' => $row[$_POST['sku']],
                        'parent_sku' => isset($_POST['parent']) ? $row[$_POST['parent']] : ($inventoryProduct ? $inventoryProduct->parent_sku : null),
                        'referencia' => isset($_POST['referencia']) ? $row[$_POST['referencia']] : ($inventoryProduct ? $inventoryProduct->referencia : null),
                        'name' => isset($_POST['nombre_producto']) ? $row[$_POST['nombre_producto']] : ($inventoryProduct ? $inventoryProduct->name : null),
                        //España
                        'precio_de_costo' => isset($_POST['precio_coste']) ? $row[$_POST['precio_coste']] : ($inventoryProduct ? $inventoryProduct->precio_de_costo : null),
                        'precio_de_costo_oferta' => isset($_POST['precio_coste_oferta']) ? $row[$_POST['precio_coste_oferta']] : ($inventoryProduct ? $inventoryProduct->precio_de_costo_oferta : null),
                        'regular_price' => isset($_POST['precio']) ? $row[$_POST['precio']] : ($inventoryProduct ? $inventoryProduct->regular_price : null),
                        'sale_price' => isset($_POST['precio_oferta']) ? $row[$_POST['precio_oferta']] : ($inventoryProduct ? $inventoryProduct->sale_price : null),
                        'gastos_de_gestion' => isset($_POST['gastos_gestion']) ? $row[$_POST['gastos_gestion']] : ($inventoryProduct ? $inventoryProduct->gastos_de_gestion : null),
                        'precio_de_transporte' => isset($_POST['precio_transporte']) ? $row[$_POST['precio_transporte']] : ($inventoryProduct ?  $inventoryProduct->precio_de_transporte : null),
                        //Francia
                        '_francia_precio_de_costo' => isset($_POST['precio_de_costo_fr']) ? $row[$_POST['precio_de_costo_fr']] : ($inventoryProduct ? $inventoryProduct->_francia_precio_de_costo : null),
                        '_francia_precio_de_costo_oferta' => isset($_POST['precio_de_costo_oferta_fr']) ? $row[$_POST['precio_de_costo_oferta_fr']] : ($inventoryProduct ? $inventoryProduct->_francia_precio_de_costo_oferta : null),
                        '_francia_regular_price' => isset($_POST['precio_fr']) ? $row[$_POST['precio_fr']] : ($inventoryProduct ? $inventoryProduct->_francia_regular_price : null),
                        '_francia_sale_price' => isset($_POST['precio_oferta_fr']) ? $row[$_POST['precio_oferta_fr']] : ($inventoryProduct ? $inventoryProduct->_francia_sale_price : null),
                        '_francia_gastos_de_gestion' => isset($_POST['gastos_de_gestion_fr']) ? $row[$_POST['gastos_de_gestion_fr']] : ($inventoryProduct ? $inventoryProduct->_francia_gastos_de_gestion : null),
                        '_francia_precio_de_transporte' => isset($_POST['precio_de_transporte_fr']) ? $row[$_POST['precio_de_transporte_fr']] : ($inventoryProduct ? $inventoryProduct->_francia_precio_de_transporte : null),                
                        //Portugal
                        '_portugal_precio_de_costo' => isset($_POST['precio_de_costo_pt']) ? $row[$_POST['precio_de_costo_pt']] : ($inventoryProduct ? $inventoryProduct->_portugal_precio_de_costo : null),
                        '_portugal_precio_de_costo_oferta' => isset($_POST['precio_de_costo_oferta_pt']) ? $row[$_POST['precio_de_costo_oferta_pt']] : ($inventoryProduct ? $inventoryProduct->_portugal_precio_de_costo_oferta : null),
                        '_portugal_regular_price' => isset($_POST['precio_pt']) ? $row[$_POST['precio_pt']] : ($inventoryProduct ? $inventoryProduct->_portugal_regular_price : null),
                        '_portugal_sale_price' => isset($_POST['precio_oferta_pt']) ? $row[$_POST['precio_oferta_pt']] : ($inventoryProduct ? $inventoryProduct->_portugal_sale_price : null),
                        '_portugal_gastos_de_gestion' => isset($_POST['gastos_de_gestion_pt']) ? $row[$_POST['gastos_de_gestion_pt']] : ($inventoryProduct ? $inventoryProduct->_portugal_gastos_de_gestion : null),
                        '_portugal_precio_de_transporte' => isset($_POST['precio_de_transporte_pt']) ? $row[$_POST['precio_de_transporte_pt']] : ($inventoryProduct ? $inventoryProduct->_portugal_precio_de_transporte : null),
                        //Belgica
                        '_belgica_precio_de_costo' => isset($_POST['precio_de_costo_be']) ? $row[$_POST['precio_de_costo_be']] : ($inventoryProduct ?  $inventoryProduct->_belgica_precio_de_costo : null),
                        '_belgica_precio_de_costo_oferta' => isset($_POST['precio_de_costo_oferta_be']) ? $row[$_POST['precio_de_costo_oferta_be']] : ($inventoryProduct ?  $inventoryProduct->_belgica_precio_de_costo_oferta : null),
                        '_belgica_regular_price' => isset($_POST['precio_be']) ? $row[$_POST['precio_be']] : ($inventoryProduct ?  $inventoryProduct->_belgica_regular_price : null),
                        '_belgica_sale_price' => isset($_POST['precio_oferta_belgica']) ? $row[$_POST['precio_oferta_belgica']] : ($inventoryProduct ? $inventoryProduct->_belgica_sale_price : null),
                        '_belgica_gastos_de_gestion' => isset($_POST['gastos_de_gestion_be']) ? $row[$_POST['gastos_de_gestion_be']] : ($inventoryProduct ?  $inventoryProduct->_belgica_gastos_de_gestion : null),
                        '_belgica_precio_de_transporte' => isset($_POST['precio_de_transporte_be']) ? $row[$_POST['precio_de_transporte_be']] : ($inventoryProduct ?  $inventoryProduct->_belgica_precio_de_transporte : null),
                        //Dinamarca
                        '_dinamarca_precio_de_costo' => isset($_POST['precio_de_costo_de']) ? $row[$_POST['precio_de_costo_de']] : ($inventoryProduct ? $inventoryProduct->_dinamarca_precio_de_costo : null),
                        '_dinamarca_precio_de_costo_oferta' => isset($_POST['precio_de_costo_oferta_de']) ? $row[$_POST['precio_de_costo_oferta_de']] : ($inventoryProduct ? $inventoryProduct->_dinamarca_precio_de_costo_oferta : null),                        
                        '_dinamarca_regular_price' => isset($_POST['precio_de']) ? $row[$_POST['precio_de']] : ($inventoryProduct ? $inventoryProduct->_dinamarca_regular_price : null),
                        '_dinamarca_sale_price' => isset($_POST['precio_oferta_de']) ? $row[$_POST['precio_oferta_de']] : ($inventoryProduct ?  $inventoryProduct->_dinamarca_sale_price : null),
                        '_dinamarca_gastos_de_gestion' => isset($_POST['gastos_de_gestion_de']) ? $row[$_POST['precio_de']] : ($inventoryProduct ? $inventoryProduct->_dinamarca_gastos_de_gestion : null),
                        '_dinamarca_precio_de_transporte' => isset($_POST['precio_de_transporte_de']) ? $row[$_POST['precio_de']] : ($inventoryProduct ? $inventoryProduct->_dinamarca_precio_de_transporte : null),                        
                        //Irlanda
                        '_irlanda_precio_de_costo' => isset($_POST['precio_de_costo_en']) ? $row[$_POST['precio_de_costo_en']] : ($inventoryProduct ?  $inventoryProduct->_irlanda_precio_de_costo : null),
                        '_irlanda_precio_de_costo_oferta' => isset($_POST['precio_de_costo_oferta_en']) ? $row[$_POST['precio_de_costo_oferta_en']] : ($inventoryProduct ?  $inventoryProduct->_irlanda_precio_de_costo_oferta : null),                        
                        '_irlanda_regular_price' => isset($_POST['precio_en']) ? $row[$_POST['precio_en']] : ($inventoryProduct ?  $inventoryProduct->_irlanda_regular_price : null),
                        '_irlanda_sale_price' => isset($_POST['precio_oferta_en']) ? $row[$_POST['precio_oferta_en']] : ($inventoryProduct ? $inventoryProduct->_irlanda_sale_price : null),
                        '_irlanda_gastos_de_gestion' => isset($_POST['gastos_de_gestion_en']) ? $row[$_POST['gastos_de_gestion_en']] : ($inventoryProduct ?  $inventoryProduct->_irlanda_gastos_de_gestion : null),
                        '_irlanda_precio_de_transporte' => isset($_POST['precio_de_transporte_en']) ? $row[$_POST['precio_de_transporte_en']] : ($inventoryProduct ?  $inventoryProduct->_irlanda_precio_de_transporte : null),                        
                        //Alemania
                        '_alemania_precio_de_costo' => isset($_POST['precio_de_costo_al']) ? $row[$_POST['precio_de_costo_al']] : ($inventoryProduct ?  $inventoryProduct->_alemania_precio_de_costo : null),
                        '_alemania_precio_de_costo_oferta' => isset($_POST['precio_de_costo_oferta_al']) ? $row[$_POST['precio_en']] : ($inventoryProduct ?  $inventoryProduct->_alemania_precio_de_costo_oferta : null),
                        '_alemania_regular_price' => isset($_POST['precio_al']) ? $row[$_POST['precio_al']] : ($inventoryProduct ?  $inventoryProduct->_alemania_regular_price : null),
                        '_alemania_sale_price' => isset($_POST['precio_oferta_al']) ? $row[$_POST['precio_oferta_al']] : ($inventoryProduct ?  $inventoryProduct->_alemania_sale_price : null),
                        '_alemania_gastos_de_gestion' => isset($_POST['gastos_de_gestion_al']) ? $row[$_POST['gastos_de_gestion_al']] : ($inventoryProduct ?  $inventoryProduct->_alemania_gastos_de_gestion : null),
                        '_alemania_precio_de_transporte' => isset($_POST['precio_de_transporte_al']) ? $row[$_POST['precio_de_transporte_al']] : ($inventoryProduct ?  $inventoryProduct->_alemania_precio_de_transporte : null),
                        //Italia
                        '_italia_precio_de_costo' => isset($_POST['precio_de_costo_it']) ? $row[$_POST['precio_de_costo_it']] : ($inventoryProduct ?  $inventoryProduct->_italia_precio_de_costo : null),
                        '_italia_precio_de_costo_oferta' => isset($_POST['precio_de_costo_oferta_it']) ? $row[$_POST['precio_de_costo_oferta_it']] : ($inventoryProduct ?  $inventoryProduct->_italia_precio_de_costo_oferta : null),
                        '_italia_regular_price' => isset($_POST['precio_it']) ? $row[$_POST['precio_it']] : ($inventoryProduct ?  $inventoryProduct->_italia_regular_price : null),
                        '_italia_sale_price' => isset($_POST['precio_oferta_it']) ? $row[$_POST['precio_oferta_it']] : ($inventoryProduct ?  $inventoryProduct->_italia_sale_price : null),
                        '_italia_gastos_de_gestion' => isset($_POST['gastos_de_gestion_it']) ? $row[$_POST['gastos_de_gestion_it']] : ($inventoryProduct ?  $inventoryProduct->_italia_gastos_de_gestion : null),
                        '_italia_precio_de_transporte' => isset($_POST['precio_de_transporte_it']) ? $row[$_POST['precio_de_transporte_it']] : ($inventoryProduct ?  $inventoryProduct->_italia_precio_de_transporte : null),

                        'imported'    =>  0,
                        'restrictions'    =>  isset($restriccionesJson) ? $restriccionesJson : [],
                     ]
                  );
                  $res_inventory = $res_inventory->id;

                  if (isset($_POST['tipo']) && $row[$_POST['tipo']] == "variation") 
                  {
                     if (isset($_POST['Variacion'])) {
                        $clearVariation = str_replace(", ", ",", $row['Variacion']);
                        $variations_name = explode(",", $clearVariation);
                        foreach ($variations_name as $var_name) {
                           $var_name = trim($var_name);
                           $this->variations_values[] = array(
                              'name' => $var_name,
                              'value' =>  $row[$var_name]
                           );
                        }
                        $this->variations[] = [
                           'variation' => $this->variations_values,
                        ];
                     }
                     $variationProduct = Variation::where("sku", $row[$_POST['sku']])->first();

                     $publish = 0;
                     if (isset($_POST['publish'])) 
                     {
                        if($row[$_POST['publish']]==="1" || $row[$_POST['publish']]==="Si") 
                        {
                           $publish = 1;
                        } 
                        elseif ($row[$_POST['publish']]==="0" || $row[$_POST['publish']]==="No") 
                        {
                           $publish = 0;
                        }
                     } 
                     else 
                     {
                        if( $variationProduct ) $publish = $variationProduct->publish; else $publish = 0;
                     }

                     $internalData = [];
                     $dimensions = [];

                     // Obtener los valores de internal_label y internal_values del Excel
                     $internalLabels = isset($_POST['internal_label']) ? $row[$_POST['internal_label']] : null;
                     $internalValues = isset($_POST['internal_value']) ? $row[$_POST['internal_value']] : null;

                     if (!empty($internalLabels) && !empty($internalValues)) 
                     {
                        // Convertir las cadenas de internal_label y internal_values en arrays
                        $labels = explode("|", $internalLabels);
                        $values = explode("|", $internalValues);

                        // Crear un array asociativo con internal_label como clave y internal_values como valor
                        $internalData = array_combine($labels, $values);
                        $internalDataJson = json_encode(['internal_data' => $internalData]);
                     }

                     $dimensions = [
                        "longitud" => isset($_POST['longitud']) ? $row[$_POST['longitud']] : null,
                        "anchura" => isset($_POST['anchura']) ? $row[$_POST['anchura']] : null,
                        "altura" => isset($_POST['altura']) ? $row[$_POST['altura']] : null
                     ];

                     $dimensions = json_encode($dimensions);

                     $res_variation = Variation::updateOrCreate(
                        [
                           'sku' => $row[$_POST['sku']]
                        ],
                        [
                           'sku' => $row[$_POST['sku']],
                           'parent_sku' => isset($_POST['parent']) ? $row[$_POST['parent']] : ($variationProduct ? $variationProduct->parent_sku : null),
                           'name'  => isset($_POST['nombre_producto']) ? $row[$_POST['nombre_producto']] : ($variationProduct ? $variationProduct->name : null),
                           'short_description'    => isset($_POST['descripcion_corta']) ? $row[$_POST['descripcion_corta']] : ($variationProduct ? $variationProduct->short_description : null),
                           'description'    => isset($_POST['descripcion']) ? $row[$_POST['descripcion']] : ($variationProduct ? $variationProduct->description : null),
                           'inventory_id'  => isset($_POST['sku']) ? Inventory::where("sku", $row[$_POST['sku']])->first()->id : ($variationProduct ? $variationProduct->inventory_id : null),
                           'additional_id' => isset($_POST['sku']) ? AdditionalField::where("sku", $row[$_POST['sku']])->first()->id : ($variationProduct ? $variationProduct->additional_id : null),
                           'shipping_class'    => isset($_POST['shipping_class']) ? $row[$_POST['shipping_class']] : ($variationProduct ? $variationProduct->shipping_class : null),
                           'variations' =>  $this->variations ? json_encode($this->variations) : ($variationProduct ? $variationProduct->variations : '[]'),
                           // 'attributes' => $this->attributes ? json_encode($this->attributes) :($variationProduct ? $variationProduct->attributes : []),
                           'weight'    => isset($_POST['peso']) ? $row[$_POST['peso']] : ($variationProduct ? $variationProduct->weight : null),
                           'images'    => isset($_POST['imagen']) ? $row[$_POST['imagen']] : ($variationProduct ? $variationProduct->images : null),
                           'tax_class'    => isset($_POST['iva']) ? $row[$_POST['iva']] : ($product ? $product->tax_class : null),
                           'internal_data' => isset($internalDataJson) ? '[' . $internalDataJson . ']' : '[]',
                           'dimensions' => isset($dimensions) ? '[' . $dimensions . ']' : '[]',
                           'publish'    => $publish,
                        ]
                     );
                     $res_variation = $res_variation->id;

                     $inventoryProduct = Inventory::where("sku", $row[$_POST['sku']])->first();
                     // INVENTORY VARIATIONS
                  }
                  $this->attributes = [];
                  $this->attributes_value = [];
                  $this->tags_id = [];
                  $this->variations = [];
                  $this->variations_values = [];
                  $this->product_categories_id = [];
               }
         } 
         catch (Exception $e) 
         {
            $status = 0;
            $report = $e->message;
         }

         $this->log([
            "row" => $i,
            "sku" => $prod_sku,
            "tag" => $res_tag,
            "categories" => $res_categories,
            "supplier" => $res_supplier,
            "brand" => $res_brand,
            "additionalField" => $res_additionalField,
            "product" => $res_product,
            "inventory" => $res_inventory,
            "variation" => $res_variation,
            "status" => $status,
            "report" => $report
         ]);

         $i++;
      } //for

      $ok = 0;
      foreach( $this->productImportLog as $item )
      {
         if ($item["status"] === 1) $ok++; 
      }
      $percentage = ( $ok*100 )/ count($this->productImportLog);
      $user_id = 4;
      $log = json_encode($this->productImportLog);

      $this->set_product_import( $user_id, $status, $percentage, $log );
   }

   public function log($log = [])
   {
      array_push($this->productImportLog, $log);
   }

   public function set_product_import($user_id, $status, $percentage, $log)
   {
      ProductImport::create([
         "user_id" => $user_id,
         "status" => $status,
         "percentage" => $percentage,
         "log" => $log
      ]);
   }

}
