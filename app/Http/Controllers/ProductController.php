<?php namespace App\Http\Controllers;

use App\Http\Controllers\ContactController;

use App\Models\Product;
use App\Models\Inventory;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Variation;
use App\Models\Supplier;
use App\Models\Brand;
use App\Models\Tag;
use App\Models\Categories;
use App\Models\AdditionalField;
use App\Models\Contact;
use App\Models\NotifysType;
use App\Models\Blog;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Intervention\Image\Facades\Image;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductExport;
use Carbon\Carbon;
use NumberFormatter;

use App\Mail\NotificationStock as notificationStock;

use Exception;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
   private $baseUrl = null;
   private $crmUrl = null;

   /**
    * Create a new controller instance.
    *
    * @return void
    */
   public function __construct()
   {
      $this->baseUrl = trim(strval(env('API_ENDPOINT')));
      $this->crmUrl = trim(strval(env('URL_CRM')));
   }

   /**
    * Display a listing of the resource.
    *
    */
   public function index(Request $request)
   {
      $show_products_quantity = env("SIZE_PAGE");

      if (isset($request->size_page)) $show_products_quantity = $request->size_page;

      $productController = $this;

      $product_name = $request->filter_name;
      $product_sku = $request->search_sku;
      $product_barcode = $request->filter_bar_code;
      $product_reference = $request->reference;
      $product_supplier = $request->filter_supplier;
      $product_brand = $request->product_brand;
      $product_publish = $request->publish;

      $problem_prices = $request->problem_prices;
      if (isset($request->filter_column) && ($request->filter_column === "problem_price")) $problem_prices = 1;

      $query = Product::latest()
         ->select(DB::raw('DISTINCT products.*'),
                  'inventories_inv.referencia as additional_reference',
                  'additional_fields.barcode as additional_barcode',
                  'inventories.problem_price as problem_price',
                  'suppliers.name as supplier_name',
                  'brands.name as brand_name',
                  'variations.id as variations_id')
         ->leftJoin('suppliers', 'suppliers.id', '=', 'products.supplier_id')
         ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
         ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
         ->leftJoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id')
         ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
         ->leftJoin('additional_fields as additional_fields_inv', 'additional_fields_inv.id', '=', 'products.additional_id')
         ->leftJoin('inventories as inventories_inv', 'inventories_inv.sku', '=', 'products.sku')
         ->where(function ($query) use ($product_sku) {
            $query->where('products.sku', 'LIKE', "%$product_sku%")
               ->orWhere('variations.sku', 'LIKE', "%$product_sku%");
         })
         ->where(DB::raw('COALESCE(products.name, 0)'), 'LIKE', "%$product_name%")
         ->where(DB::raw('COALESCE(products.publish, 0)'), 'LIKE', "%$product_publish%")
         ->where(DB::raw('COALESCE(additional_fields.barcode, 0)'), 'LIKE', "%$product_barcode%")
         ->where(function ($query) use ($problem_prices) {
            $query->where('inventories.problem_price', 'LIKE', "%$problem_prices%")
               ->orWhere('inventories_inv.problem_price', 'LIKE', "%$problem_prices%");
         })
         ->where(DB::raw('COALESCE(additional_fields.reference, 0)'), 'LIKE', "%$product_reference%")
         ->where('suppliers.name', 'LIKE', "%$product_supplier%")
         ->where('brands.name', 'LIKE', "%$product_brand%")
         ->groupBy('products.sku');

      if (isset($request->filter_column) && ($request->filter_column === "filled"))
      {
         $response = new Collection($query->get());

         $response = $response->filter(function ($item) {
            if ($this->calculateCompletionPercentage($item) < 100) return true;
         });

         $total = count($response);
         $perPage = $show_products_quantity;
         if (isset($request->page)) $currentPage = intval($request->page); else $currentPage = 1;
         $options = ["path" => $request->url(), "query" => $request->query()];

         $products = new LengthAwarePaginator($response->forPage($currentPage, $perPage), $total, $perPage, $currentPage, $options);
      }
      else
      {
         $products = $query->paginate($show_products_quantity);
      }

      $query_string = null;

      if ( isset($_SERVER["QUERY_STRING"]) )
      {
         $query_string = $_SERVER["QUERY_STRING"];
         $path = "products?" . trim($query_string);
         $products->setPath($path);
      }

      return view('products.index', [
         'query_string' => $query_string,
         'show_products_quantity' => $show_products_quantity,
         'products' => $products,
         'productController' => $productController,
      ]);
   }

   /**
      * Display a listing of the resource.
      *
      */
   public function json(Request $request)
   {
      $product_name = $request->filter_name;
      $product_sku = $request->search_sku;
      $product_barcode = $request->filter_bar_code;
      $product_reference = $request->reference;
      $product_supplier = $request->filter_supplier;
      $product_brand = $request->product_brand;
      $product_publish = $request->publish;
      $problem_prices = $request->problem_prices;

      $productsJoin = Product::latest()
         ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
         ->leftJoin('products AS parent_products', 'parent_products.sku', '=', 'variations.parent_sku')
         ->join('additional_fields', 'additional_fields.id', '=', 'products.additional_id')
         ->join('inventories', 'inventories.sku', '=', 'products.sku')
         ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
         ->join('brands', 'brands.id', '=', 'products.brand_id')
         ->select(
         DB::raw('DISTINCT products.*'),
         'additional_fields.reference as additional_reference',
         'additional_fields.barcode as additional_barcode',
         'inventories.problem_price as problem_price',
         'suppliers.name as supplier_name',
         'brands.name as brand_name',
         'parent_products.sku as parent_sku'
         )
         ->where(function ($query) use ($product_sku) {
            $query->where('products.sku', 'LIKE', "%$product_sku%")
               ->orWhere('variations.sku', 'LIKE', "%$product_sku%");
         })
         ->where(DB::raw('COALESCE(products.name,0)'), 'LIKE', "%$product_name%")
         ->where(DB::raw('COALESCE(products.publish,0)'), 'LIKE', "%$product_publish%")
         ->where(DB::raw('COALESCE(additional_fields.barcode,0)'), 'LIKE', "%$product_barcode%")
         ->where(DB::raw('COALESCE(inventories.problem_price,0)'), 'LIKE', "%$problem_prices%")
         ->where(DB::raw('COALESCE(additional_fields.reference,0)'), 'LIKE', "%$product_reference%")
         ->where('suppliers.name', 'LIKE', "%$product_supplier%")
         ->where('brands.name', 'LIKE', "%$product_brand%")
         ->groupBy('products.sku')
         ->cursor()
         ->remember(600);

      return json_encode(["data" => $productsJoin]);
   }

   /**
      * Show the form for creating a new resource.
      *
      */
   public function create(Product $product)
   {
      return view('products.create.index', [
         'attributes' => Attribute::get(),
         'attribute_values' => AttributeValue::get(),
         'tags' => Tag::get(),
         'suppliers' => Supplier::get(),
         'brands' => Brand::get(),
      ]);
   }

   /**
      * Show the max products.
      *
      */
   public function getMax(): int
   {
      return Product::where("publish", 1)
         ->cursor()
         ->remember(600)
         ->count();
   }

   /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $additional_field = new AdditionalField;
      $additional_field->sku = $request->sku;
      $additional_field->cash_on_delivery = $request->cash_on_delivery;
      $additional_field->volume = $request->volumen;
      $additional_field->min_amount = $request->min_quantity;
      $additional_field->multiple = $request->multiplo;
      $additional_field->barcode = $request->barcode;
      $additional_field->supplier_purchase_units = $request->supplier_units;

      $additional_field->type_management_stock = $request->management_type; //Tipo de gestión de stock
      $additional_field->delivery_place_out_stock = $request->days_without_stock; //Plazo de entrega sin stock
      $additional_field->supplier_stock = $request->supplier_stock; //Stock del proveedor
      $additional_field->stock_local = $request->stock_local; //Stock local
      $additional_field->prox_stock = $request->proxima_entrada_de_stock; //Proxima entrada de stock
      $additional_field->date_prox_stock = $request->date_next_stock; //Fecha proxima entrada stock
      $additional_field->min_amount = $request->min_amount; //Stock mínimo
      $additional_field->max_amount = isset($request->max_amount) ? $request->max_amount : 0; //Stock máximo
      $additional_field->save();

      if ($request->provincia) {
         $attributes = [];
         $provincias = $request->provincia;

         foreach ($provincias as $key => $provincia_id) {
            $name1 = "municipios-" . $key;
            $attributes[] = [
               "id" => $provincia_id,
               "name" => Attribute::where(['id' => $provincia_id])->first()->name,
               "value" => $request->$name1
            ];
         }
      }

      $data_fields = [];

      $custom_logistic_fields = [];
      $fieldKeys = $request->internal_data_input_label;
      $fieldValues = $request->internal_data_input_input;

      if ($fieldKeys) {
         foreach ($fieldKeys as $index => $key) {
            $value = $fieldValues[$index];
            $custom_logistic_fields[$key] = $value;
         }

         $data_fields[] = [
            'internal_data' => $custom_logistic_fields
         ];

         $data_fields = json_encode($data_fields);
      }

      $product = new Product;
      $product->sku = $request->sku;
      $product->attributes = $request->attribute_values;
      $product->supplier_id = $request->seetings_supplier;
      $product->brand_id = $request->settings_brand;
      $product->additional_id = $additional_field->id;
      $product->name = $request->product_name;
      $product->slug = Str::slug($request->product_name);
      $product->product_type = $request->product_type;
      $product->publish = 0;
      $product->internal_data = $data_fields;
      $product->short_description = $request->short_description;
      $product->tax_class = $request->IVA;
      $product->shipping_class = $request->shipping_class;
      $product->description = $request->description;
      $product->weight = $request->weight;
      // $product->user_id = Auth::user()->id;

      $dimensions = [
         'longitud' => $request->length,
         'anchura' => $request->width,
         'altura' => $request->height,
      ];

      $dimensions = json_encode($dimensions);
      $dimensions = '[' . $dimensions . ']';

      $tags_id = $request->labels;

      $product->dimensions = $dimensions;
      $product->tags_id = $tags_id;

        if ($request->hasFile('featured_image') && $request->file('featured_image')->isValid()) {
            $file = $request->file('featured_image');

            // Definir nombre del archivo
            if (empty($request->product_name)) {
                $filename = $file->getClientOriginalName();
            } else {
                $slug = Str::slug($request->product_name);
                $slug = strtolower($slug);
                $filename = $slug . '.webp'; // formato optimizado
            }

            // Redimensionar y optimizar
            $image = Image::make($file)
                ->resize(800, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('webp', 75); // puedes ajustar el formato/calidad

            // Guardar imagen temporal en storage
            $tempPath = storage_path('app/temp/' . $filename);
            $image->save($tempPath);


            // Limpiar colección anterior
            $product->clearMediaCollectionExcept('featured_image', false);

            // Añadir imagen optimizada desde el path temporal
            $product->addMedia($tempPath)
                ->usingFileName($filename)
                ->toMediaCollection('featured_image');

            // Opcional: eliminar archivo temporal
            unlink($tempPath);
        }

      if ($request->hasFile('gallery')) {
         $filegalleries = $product->addMultipleMediaFromRequest(['gallery'])
         ->each(function ($filegallery) {
            $filegallery->toMediaCollection('gallery');
         });
      }

      if ($request->hasFile('pdfs')) {
         $pdfFiles = $request->file('pdfs');
         $pdfPaths = [];
         $filesPdfUpload = [];

         $date = Carbon::now()->format('Y') . '/' . Carbon::now()->format('m');

         foreach ($pdfFiles as $pdfFile) {
            $FileName = $pdfFile->getClientOriginalName();
            $pdfFile->move(public_path('pdfs/products/' . $date), $FileName);
            $path_image = '/pdfs/products/' . $date . '/' . $FileName;

            $pdfPaths[] = $path_image;
         }

         $product->pdfs = implode(',', $pdfPaths);
      }

      $product->save();

      $inventory = new Inventory;
      $inventory->woo_product_id = $request->woo_product_id;
      $inventory->sku = $request->sku;
      $inventory->problem_price = 0;
      //España
      $inventory->precio_de_costo = $request->cost_price;
      $inventory->precio_de_costo_oferta = $request->precio_de_costo_oferta;
      $inventory->regular_price = $request->regular_price;
      $inventory->sale_price = $request->sale_price;
      $inventory->gastos_de_gestion = $request->gestion_cost;
      $inventory->precio_de_transporte = $request->transport_price;
      //Francia
      $inventory->_francia_precio_de_costo = $request->_francia_cost_price;
      $inventory->_francia_precio_de_costo_oferta = $request->_francia_precio_de_costo_oferta;
      $inventory->_francia_regular_price = $request->_francia_regular_price;
      $inventory->_francia_sale_price = $request->_francia_sale_price;
      $inventory->_francia_gastos_de_gestion = $request->_francia_gestion_cost;
      $inventory->_francia_precio_de_transporte = $request->_francia_transport_price;
      //Portugal
      $inventory->_portugal_precio_de_costo = $request->_portugal_cost_price;
      $inventory->_portugal_precio_de_costo_oferta = $request->_portugal_precio_de_costo_oferta;
      $inventory->_portugal_regular_price = $request->_portugal_regular_price;
      $inventory->_portugal_sale_price = $request->_portugal_sale_price;
      $inventory->_portugal_gastos_de_gestion = $request->_portugal_gestion_cost;
      $inventory->_portugal_precio_de_transporte = $request->_portugal_transport_price;
      //Belgica
      $inventory->_belgica_precio_de_costo = $request->_belgica_cost_price;
      $inventory->_belgica_precio_de_costo_oferta = $request->_belgica_precio_de_costo_oferta;
      $inventory->_belgica_regular_price = $request->_belgica_regular_price;
      $inventory->_belgica_sale_price = $request->_belgica_sale_price;
      $inventory->_belgica_gastos_de_gestion = $request->_belgica_gestion_cost;
      $inventory->_belgica_precio_de_transporte = $request->_belgica_transport_price;
      //Dinamarca
      $inventory->_dinamarca_precio_de_costo = $request->_dinamarca_cost_price;
      $inventory->_dinamarca_precio_de_costo_oferta = $request->_dinamarca_precio_de_costo_oferta;
      $inventory->_dinamarca_regular_price = $request->_dinamarca_regular_price;
      $inventory->_dinamarca_sale_price = $request->_dinamarca_sale_price;
      $inventory->_dinamarca_gastos_de_gestion = $request->_dinamarca_gestion_cost;
      $inventory->_dinamarca_precio_de_transporte = $request->_dinamarca_transport_price;
      //Irlanda
      $inventory->_irlanda_precio_de_costo = $request->_irlanda_cost_price;
      $inventory->_irlanda_precio_de_costo_oferta = $request->_irlanda_precio_de_costo_oferta;
      $inventory->_irlanda_regular_price = $request->_irlanda_regular_price;
      $inventory->_irlanda_sale_price = $request->_irlanda_sale_price;
      $inventory->_irlanda_gastos_de_gestion = $request->_irlanda_gestion_cost;
      $inventory->_irlanda_precio_de_transporte = $request->_irlanda_transport_price;
      //Alemania
      $inventory->_alemania_precio_de_costo = $request->_alemania_cost_price;
      $inventory->_alemania_precio_de_costo_oferta = $request->_alemania_precio_de_costo_oferta;
      $inventory->_alemania_regular_price = $request->_alemania_regular_price;
      $inventory->_alemania_sale_price = $request->_alemania_sale_price;
      $inventory->_alemania_gastos_de_gestion = $request->_alemania_gestion_cost;
      $inventory->_alemania_precio_de_transporte = $request->_alemania_transport_price;
      //Italia
      $inventory->_italia_precio_de_costo = $request->_italia_cost_price;
      $inventory->_italia_precio_de_costo_oferta = $request->_italia_precio_de_costo_oferta;
      $inventory->_italia_regular_price = $request->_italia_regular_price;
      $inventory->_italia_sale_price = $request->_italia_sale_price;
      $inventory->_italia_gastos_de_gestion = $request->_italia_gestion_cost;
      $inventory->_italia_precio_de_transporte = $request->_italia_transport_price;

      $inventory->save();

      //Variables de variaciones
      if ($request->variations) {
         $variations = $request->variations;
         $variation_sku = $request->variation_sku;
         $variation_stock = $request->variation_stock;
         $variation_reference = $request->variation_reference;
         $variation_barcode = $request->variation_barcode;
         $variation_cost_price = $request->variation_cost_price;
         $variation_precio_de_costo_oferta = $request->variation_precio_de_costo_oferta;
         $variation_transport_price = $request->variation_transport_price;
         $variation_francia_regular_price = $request->variation_francia_regular_price;
         $variation_francia_sale_price = $request->variation_francia_sale_price;
         $variation_portugal_regular_price = $request->variation_portugal_regular_price;
         $variation_portugal_sale_price = $request->variation_portugal_sale_price;
         $variation_belgica_regular_price = $request->variation_belgica_regular_price;
         $variation_belgica_sale_price = $request->variation_belgica_sale_price;
         $variation_dinamarca_regular_price = $request->variation_dinamarca_regular_price;
         $variation_dinamarca_sale_price = $request->variation_dinamarca_sale_price;
         $variation_irlanda_regular_price = $request->variation_irlanda_regular_price;
         $variation_irlanda_sale_price = $request->variation_irlanda_sale_price;
         $variation_regular_price = $request->variation_regular_price;
         $variation_sale_price = $request->variation_sale_price;
         $variation_gestion_cost = $request->variation_gestion_cost;

         if ($request->hasFile('variation_gallery')) {
            $variation_galleries = $product->addMultipleMediaFromRequest(['variation_gallery'])
            ->each(function ($variation_galery) {
               $variation_galery->toMediaCollection('variation_gallery');
            });
         }

         foreach ($variations as $key => $variation) {
            $variation_inventory = new Inventory;
            $variation_inventory->parent_sku = $inventory->sku;
            $variation_inventory->sku = $variation_sku[$key];
            $variation_inventory->referencia = $variation_reference[$key];
            $variation_inventory->regular_price = $variation_regular_price[$key];
            $variation_inventory->sale_price = $variation_sale_price[$key];
            $variation_inventory->precio_de_costo = $variation_cost_price[$key];
            $variation_inventory->gastos_de_gestion = $variation_gestion_cost[$key];
            $variation_inventory->precio_de_costo_oferta = $variation_precio_de_costo_oferta[$key];
            $variation_inventory->precio_de_transporte = $variation_transport_price[$key];
            $variation_inventory->_francia_regular_price = $variation_francia_regular_price[$key];
            $variation_inventory->_francia_sale_price = $variation_francia_sale_price[$key];
            $variation_inventory->_portugal_regular_price = $variation_portugal_regular_price[$key];
            $variation_inventory->_portugal_sale_price = $variation_portugal_sale_price[$key];
            $variation_inventory->_belgica_regular_price = $variation_belgica_regular_price[$key];
            $variation_inventory->_belgica_sale_price = $variation_belgica_sale_price[$key];
            $variation_inventory->_dinamarca_regular_price = $variation_dinamarca_regular_price[$key];
            $variation_inventory->_dinamarca_sale_price = $variation_dinamarca_sale_price[$key];
            $variation_inventory->_irlanda_regular_price = $variation_irlanda_regular_price[$key];
            $variation_inventory->_irlanda_sale_price = $variation_irlanda_sale_price[$key];
            $variation_inventory->save();

            $variation = new Variation;
            $variation->inventory_id = $variation_inventory->id;
            $variation->save();

            //////////
            $variation_additional_field = new AdditionalField;
            $variation_additional_field->sku = $request->variation_sku[$key];
            $variation_additional_field->parent_sku = $request->sku;
            $variation_additional_field->reference = $request->variation_reference;
            $variation_additional_field->cash_on_delivery = $request->variation_cash_on_delivery;
            $variation_additional_field->volume = $request->variation_volumen;
            $variation_additional_field->multiple = $request->variation_multiplo;
            $variation_additional_field->barcode = $request->variation_barcode;
            $variation_additional_field->supplier_purchase_units = $request->variation_supplier_units;

            $variation_additional_field->type_management_stock = $request->variation_management_type; //Tipo de gestión de stock
            $variation_additional_field->delivery_place_out_stock = $request->variation_days_without_stock; //Plazo de entrega sin stock
            $variation_additional_field->supplier_stock = $request->variation_supplier_stock; //Stock del proveedor
            $variation_additional_field->stock_local = $request->variation_stock_local; //Stock local
            $variation_additional_field->prox_stock = $request->variation_proxima_entrada_de_stock; //Proxima entrada de stock
            $variation_additional_field->date_prox_stock = $request->variation_date_next_stock; //Fecha proxima entrada stock
            $variation_additional_field->min_amount = $request->variation_min_amount; //Stock mínimo
            $variation_additional_field->max_amount = $request->variation_max_amount; //Stock máximo
            $variation_additional_field->save();
         }
      }

      if ($product->product_type == "variable" && $product->images == NULL) {
         $variations_prod = Variation::where("parent_sku", $product->sku)->get();
         foreach ($variations_prod as $key => $var) {
            if ($var->images) {
               $prod_img = $var->images;
               $product->images = $prod_img;
               $product->save();
               break;
            }
         }
      }

      return redirect("products/{$product->id}/edit/?product_id={$product->id}");
   }

   /**
      * Display the specified resource.
      *
      * @param  \App\Models\Product  $product
      * @return \Illuminate\Http\Response
      */
   public function show(Product $product)
   {
      $product = new Product();

      return $product->get();
   }

   /**
    * Show the form for editing the specified resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function edit($product, Request $request)
   {
      $variations = null;
      $additional_field = null;
      $inventory = null;
      $library_images_var = [];

      $product = Product::where("id", $product)->first();

      if (file_exists(public_path('library-images/'))){
         $files = File::allFiles(public_path('library-images/'));
         $sku = $product->sku;
         $library_images = array_filter($files, function($img) use($sku) {
            return str_contains($img->getRelativePathName(), $sku);
         });
      }

      if ($product->product_type === "simple")
      {
         $additional_field = AdditionalField::where('id', $product->additional_id)->first();
         $inventory = Inventory::where('sku', $product->sku)->first();
      }
      elseif ($product->product_type === "variable")
      {
         $variations = Variation::where('parent_sku', $product->sku)
            ->orderBy('parent_sku', 'asc')
            ->orderBy('position', 'asc')
            ->orderBy('sku', 'asc')
            ->get();

         if (file_exists(public_path('library-images/'))){
            foreach($variations as $var){
               $sku = $var->sku;
               $liv = array_filter($files, function($img) use($sku) {
                  return str_contains($img->getRelativePathName(), $sku);
               });
               $library_images_var = array_merge($library_images_var, $liv);
            }
         }
      }

      $related_products = json_decode(Product::orderBy('name', 'asc')
         ->join('inventories', 'inventories.sku', '=', 'products.sku')
         ->select('products.id', 'products.sku', 'products.name', 'inventories.referencia')
         ->get(), true);

      $data = [
         'product' => $product,
         'attributes' => Attribute::all(),
         'tags' => Tag::all(),
         'categories' => Categories::all(),
         'variations' => $variations,
         'inventory' => $inventory,
         'additional_field' => $additional_field,
         'dimensions' => $product->dimensions,
         'tags_id' => $product->tags_id,
         'categories_id' => $product->categories_id,
         'suppliers' => Supplier::get(),
         'brands' => Brand::get(),
         'attribute_values' => AttributeValue::get(),
         "library_images" => $library_images,
         "library_images_var" => $library_images_var,
         'related_products' => $related_products,
         'related_blogs' => json_decode(Blog::where('publish', 1)->orderBy('name', 'asc')->get(), true),
      ];

      return view('products.edit.index', $data);
   }

   /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function update(Request $request, $id)
   {
      $product = Product::where("id", $id)->first();
      $sku_old = $product->sku;

      $data_fields = [];

      $custom_logistic_fields = [];
      $fieldKeys = $request->internal_data_input_label;
      $fieldValues = $request->internal_data_input_input;

      if ($fieldKeys) {
         foreach ($fieldKeys as $index => $key) {
            $value = $fieldValues[$index];
            $custom_logistic_fields[$key] = $value;
         }

         $data_fields[] = [
            'internal_data' => $custom_logistic_fields
         ];
         $data_fields = json_encode($data_fields);
      }

      $dimensions = [];

      $dimensions = [
         'longitud' => $request->length,
         'anchura' => $request->width,
         'altura' => $request->height,
      ];
      $dimensions = json_encode($dimensions);
      $dimensions = '[' . $dimensions . ']';

      $related_ids = json_encode(isset($request->related_ids) ? $request->related_ids : []);
      $related_blogs = json_encode(isset($request->related_blogs) ? $request->related_blogs : []);

      $categories = '[]';
      $labels = '[]';

      if ($request->labels) {
         $request->labels = array_map('intval', $request->labels);
         $labels = json_encode($request->labels);
      }

      if ($request->categories) {
         $request->categories = array_map('intval', $request->categories);
         $categories = json_encode($request->categories);
      }

      $product->update([
         'woo_product_id' => $request->woo_product_id,
         'supplier_id' => $request->seetings_supplier,
         'brand_id' => $request->settings_brand,
         'attributes' => $attributes ?? [],
         'name' => $request->product_name,
         'seo' => $request->seo,
         'sku' => $request->sku,
         'short_description' => $request->short_description,
         'description' => $request->description,
         'shipping_class' => $request->shipping_class,
         'dimensions' => $dimensions,
         'tax_class' => $request->IVA,
         'weight' => $request->weight,
         'internal_data' => $data_fields,
         'tags_id' => $labels,
         'categories_id' => $categories,
         'related_ids' => $related_ids,
         'related_blogs' => $related_blogs
      ]);

      if ($request->hasFile('featured_image') && $request->file('featured_image')->isValid()) {
         $file = $request->file('featured_image');
         if (empty($product->name)) {
            $filename = $file->getClientOriginalName();
         } else {
            $slug = Str::slug($request->product_name);
            $slug = strtolower($slug);
            $filename = $slug . "." . $file->getClientOriginalExtension();
         }

         $product->clearMediaCollectionExcept('featured_image', false);
         $product->addMedia($file)
            ->usingFileName($filename)
            ->toMediaCollection('featured_image');
      }

      Inventory::where('sku', $sku_old)->first()->update($request->all());

      AdditionalField::where('id', $product->additional_id)->first()->update($request->all());

      $additional_update = AdditionalField::where('sku', $product->sku)->first();
      $additional_update->sku = $request->sku;
      $additional_update->cash_on_delivery = $request->cash_on_delivery;
      $additional_update->volume = $request->volumen;

      $additional_update->min_amount = isset($request->min_quantity) ? floatval($request->min_quantity) : 0;
      $additional_update->multiple = isset($request->multiplo) ? floatval($request->multiplo) : 0;

      $additional_update->barcode = $request->barcode;
      $additional_update->supplier_purchase_units = $request->supplier_units;

      $additional_update->type_management_stock = $request->management_type; //Tipo de gestión de stock
      $additional_update->delivery_place_out_stock = $request->days_without_stock; //Plazo de entrega sin stock
      $additional_update->supplier_stock = $request->supplier_stock; //Stock del proveedor
      $additional_update->stock_local = $request->stock_local; //Stock local
      $additional_update->prox_stock = $request->proxima_entrada_de_stock; //Proxima entrada de stock
      $additional_update->date_prox_stock = $request->date_next_stock; //Fecha proxima entrada stock
      $additional_update->max_amount = $request->max_amount; //Stock máximo
      $additional_update->save();

      $inventory = Inventory::where('sku', $product->sku)->first();

      $inventory->precio_de_costo = $request->cost_price;
      $inventory->precio_de_costo_oferta = $request->precio_de_costo_oferta;
      $inventory->gastos_de_gestion = $request->gestion_cost;
      $inventory->precio_de_transporte = $request->transport_price;

      $inventory->problem_price = $request->problem_prices;
      $inventory->save();

      if (!$request->variation_ids) {
         $this->notification_stock($request, $product->sku);
      }

      if ($request->variation_ids) {
         $variation_ids = $request->variation_ids;

         // Descripcion.
         $variation_product_name = $request->variation_product_name;
         $short_description_variation = $request->short_description_variation;
         $shipping_class = $request->variation_shipping_class;

         //España
         $variation_cost_price = $request->variation_cost_price;
         $variation_precio_de_costo_oferta = $request->variation_precio_de_costo_oferta;
         $variation_regular_price = $request->variation_regular_price;
         $variation_sale_price = $request->variation_sale_price;
         $variation_gastos_de_gestion = $request->variation_gestion_cost;
         $variation_transport_price = $request->variation_transport_price;
         //Francia
         $variation_francia_cost_price = $request->variation_francia_cost_price;
         $variation_francia_precio_de_costo_oferta = $request->variation_francia_precio_de_costo_oferta;
         $variation_francia_regular_price = $request->variation_francia_regular_price;
         $variation_francia_sale_price = $request->variation_francia_sale_price;
         $variation_francia_gastos_de_gestion = $request->variation_francia_gestion_cost;
         $variation_francia_transport_price = $request->variation_francia_transport_price;
         //Portugal
         $variation_portugal_cost_price = $request->variation_portugal_cost_price;
         $variation_portugal_precio_de_costo_oferta = $request->variation_portugal_precio_de_costo_oferta;
         $variation_portugal_regular_price = $request->variation_portugal_regular_price;
         $variation_portugal_sale_price = $request->variation_portugal_sale_price;
         $variation_portugal_gastos_de_gestion = $request->variation_portugal_gestion_cost;
         $variation_portugal_transport_price = $request->variation_portugal_transport_price;
         //Belgica
         $variation_belgica_cost_price = $request->variation_belgica_cost_price;
         $variation_belgica_precio_de_costo_oferta = $request->variation_belgica_precio_de_costo_oferta;
         $variation_belgica_regular_price = $request->variation_belgica_regular_price;
         $variation_belgica_sale_price = $request->variation_belgica_sale_price;
         $variation_belgica_gastos_de_gestion = $request->variation_belgica_gestion_cost;
         $variation_belgica_transport_price = $request->variation_belgica_transport_price;
         //Dinamarca
         $variation_dinamarca_cost_price = $request->variation_dinamarca_cost_price;
         $variation_dinamarca_precio_de_costo_oferta = $request->variation_dinamarca_precio_de_costo_oferta;
         $variation_dinamarca_regular_price = $request->variation_dinamarca_regular_price;
         $variation_dinamarca_sale_price = $request->variation_dinamarca_sale_price;
         $variation_dinamarca_gastos_de_gestion = $request->variation_dinamarca_gestion_cost;
         $variation_dinamarca_transport_price = $request->variation_dinamarca_transport_price;
         //Irlanda
         $variation_irlanda_cost_price = $request->variation_irlanda_cost_price;
         $variation_irlanda_precio_de_costo_oferta = $request->variation_irlanda_precio_de_costo_oferta;
         $variation_irlanda_regular_price = $request->variation_irlanda_regular_price;
         $variation_irlanda_sale_price = $request->variation_irlanda_sale_price;
         $variation_irlanda_gastos_de_gestion = $request->variation_irlanda_gestion_cost;
         $variation_irlanda_transport_price = $request->variation_irlanda_transport_price;
         //Alemania
         $variation_alemania_cost_price = $request->variation_alemania_cost_price;
         $variation_alemania_precio_de_costo_oferta = $request->variation_alemania_precio_de_costo_oferta;
         $variation_alemania_regular_price = $request->variation_alemania_regular_price;
         $variation_alemania_sale_price = $request->variation_alemania_sale_price;
         $variation_alemania_gastos_de_gestion = $request->variation_alemania_gestion_cost;
         $variation_alemania_transport_price = $request->variation_alemania_transport_price;
         //Italia
         $variation_italia_cost_price = $request->variation_italia_cost_price;
         $variation_italia_precio_de_costo_oferta = $request->variation_italia_precio_de_costo_oferta;
         $variation_italia_regular_price = $request->variation_italia_regular_price;
         $variation_italia_sale_price = $request->variation_italia_sale_price;
         $variation_italia_gastos_de_gestion = $request->variation_italia_gestion_cost;
         $variation_italia_transport_price = $request->variation_italia_transport_price;

         $variation_stock = $request->variation_stock;

         // Setting.
         $variation_sku = $request->variation_sku;
         $variation_weight = $request->variation_weight;
         $variation_length = $request->variation_length;
         $variation_width = $request->variation_width;
         $variation_height = $request->variation_height;
         $variation_volumen = $request->variation_volumen;
         $variation_barcode = $request->variation_barcode;
         $variation_reference = $request->variation_reference;
         $variation_supplier_stock_units = $request->variation_supplier_units;
         $variation_date_next_stock = $request->variation_date_next_stock;
         $variation_length = $request->variation_length;
         $variation_width = $request->variation_width;
         $variation_height = $request->variation_height;
         $variation_iva = $request->IVA_VARIATIONS;

         // Images.
         foreach ($variation_ids as $key => $variation_id) {
            $update_variation = Variation::findOrFail($variation_id);
            $old_sku = $update_variation->sku;

            // Config variations attributes.
            if ($request->name_attr) {
               $variations_attr = [];

               $name_attrs = $request->name_attr;
               $value_attrs = $request->value_attr;
               $sku_attrs = $request->var_sku;

               $var_skus = array_filter($sku_attrs, function ($skuAttr) use ($old_sku) {
                  return $skuAttr == $old_sku;
               });

               foreach ($var_skus as $key_attr => $attr_id) {
                  $variations_attr[] = [
                     "name" => Attribute::where(['id' => $name_attrs[$key_attr]])->first()->name,
                     "value" => $value_attrs[$key_attr]
                  ];
               }

               $variation = [
                  ["variation" => $variations_attr],
               ];
            }

            $update_variation->variations = json_encode($variation);

            $update_variation->shipping_class = $shipping_class[$key];
            $update_variation->name = $variation_product_name[$key];
            $update_variation->short_description = $short_description_variation[$key];
            $update_variation->sku = $variation_sku[$key];
            $update_variation->parent_sku = $product->sku;
            $update_variation->tax_class = $variation_iva[$key];
            $update_variation->weight = $variation_weight[$key];

            $data_fields_var = [];
            $custom_logistic_fields_var = [];
            $fieldKeys_var = $request->input("internal_data_input_label_{$variation_id}");
            $fieldValues_var = $request->input("internal_data_input_input_{$variation_id}");

            if ($fieldKeys_var) {
               foreach ($fieldKeys_var as $index_var => $key_var) {
                  $value = $fieldValues_var[$index_var];
                  $custom_logistic_fields_var[$key_var] = $value;
               }

               $data_fields_var[] = [
                  'internal_data' => $custom_logistic_fields_var
               ];
               $data_fields_var = json_encode($data_fields_var);
            }

            $update_variation->internal_data = $data_fields_var;
            $dimensions = [];
            $dimensions = [
               'longitud' => $variation_length[$key],
               'anchura' => $variation_width[$key],
               'altura' => $variation_height[$key],
            ];
            $dimensions = json_encode($dimensions);
            $dimensions = '[' . $dimensions . ']';
            $update_variation->dimensions = $dimensions;
            $update_variation->save();

            $up_inv_variation = Inventory::where('sku', $old_sku)->first();

            $up_inv_variation->precio_de_costo = $variation_cost_price[$key];
            $up_inv_variation->precio_de_costo_oferta = $variation_precio_de_costo_oferta[$key];
            $up_inv_variation->regular_price = $variation_regular_price[$key];
            $up_inv_variation->sale_price = $variation_sale_price[$key];
            $up_inv_variation->gastos_de_gestion = $variation_gastos_de_gestion[$key];
            $up_inv_variation->precio_de_transporte = $variation_transport_price[$key];

            $up_inv_variation->_francia_precio_de_costo = $variation_francia_cost_price[$key];
            $up_inv_variation->_francia_precio_de_costo_oferta = $variation_francia_precio_de_costo_oferta[$key];
            $up_inv_variation->_francia_regular_price = $variation_francia_regular_price[$key];
            $up_inv_variation->_francia_sale_price = $variation_francia_sale_price[$key];
            $up_inv_variation->_francia_gastos_de_gestion = $variation_francia_gastos_de_gestion[$key];
            $up_inv_variation->_francia_precio_de_transporte = $variation_francia_transport_price[$key];

            $up_inv_variation->_portugal_precio_de_costo = $variation_portugal_cost_price[$key];
            $up_inv_variation->_portugal_precio_de_costo_oferta = $variation_portugal_precio_de_costo_oferta[$key];
            $up_inv_variation->_portugal_regular_price = $variation_portugal_regular_price[$key];
            $up_inv_variation->_portugal_sale_price = $variation_portugal_sale_price[$key];
            $up_inv_variation->_portugal_gastos_de_gestion = $variation_portugal_gastos_de_gestion[$key];
            $up_inv_variation->_portugal_precio_de_transporte = $variation_portugal_transport_price[$key];

            $up_inv_variation->_belgica_precio_de_costo = $variation_belgica_cost_price[$key];
            $up_inv_variation->_belgica_precio_de_costo_oferta = $variation_belgica_precio_de_costo_oferta[$key];
            $up_inv_variation->_belgica_regular_price = $variation_belgica_regular_price[$key];
            $up_inv_variation->_belgica_sale_price = $variation_belgica_sale_price[$key];
            $up_inv_variation->_belgica_gastos_de_gestion = $variation_belgica_gastos_de_gestion[$key];
            $up_inv_variation->_belgica_precio_de_transporte = $variation_belgica_transport_price[$key];

            $up_inv_variation->_dinamarca_precio_de_costo = $variation_dinamarca_cost_price[$key];
            $up_inv_variation->_dinamarca_precio_de_costo_oferta = $variation_dinamarca_precio_de_costo_oferta[$key];
            $up_inv_variation->_dinamarca_regular_price = $variation_dinamarca_regular_price[$key];
            $up_inv_variation->_dinamarca_sale_price = $variation_dinamarca_sale_price[$key];
            $up_inv_variation->_dinamarca_gastos_de_gestion = $variation_dinamarca_gastos_de_gestion[$key];
            $up_inv_variation->_dinamarca_precio_de_transporte = $variation_dinamarca_transport_price[$key];

            $up_inv_variation->_irlanda_precio_de_costo = $variation_irlanda_cost_price[$key];
            $up_inv_variation->_irlanda_precio_de_costo_oferta = $variation_irlanda_precio_de_costo_oferta[$key];
            $up_inv_variation->_irlanda_regular_price = $variation_irlanda_regular_price[$key];
            $up_inv_variation->_irlanda_sale_price = $variation_irlanda_sale_price[$key];
            $up_inv_variation->_irlanda_gastos_de_gestion = $variation_irlanda_gastos_de_gestion[$key];
            $up_inv_variation->_irlanda_precio_de_transporte = $variation_irlanda_transport_price[$key];

            $up_inv_variation->_alemania_precio_de_costo = $variation_alemania_cost_price[$key];
            $up_inv_variation->_alemania_precio_de_costo_oferta = $variation_alemania_precio_de_costo_oferta[$key];
            $up_inv_variation->_alemania_regular_price = $variation_alemania_regular_price[$key];
            $up_inv_variation->_alemania_sale_price = $variation_alemania_sale_price[$key];
            $up_inv_variation->_alemania_gastos_de_gestion = $variation_alemania_gastos_de_gestion[$key];
            $up_inv_variation->_alemania_precio_de_transporte = $variation_alemania_transport_price[$key];

            $up_inv_variation->_italia_precio_de_costo = $variation_italia_cost_price[$key];
            $up_inv_variation->_italia_precio_de_costo_oferta = $variation_italia_precio_de_costo_oferta[$key];
            $up_inv_variation->_italia_regular_price = $variation_italia_regular_price[$key];
            $up_inv_variation->_italia_sale_price = $variation_italia_sale_price[$key];
            $up_inv_variation->_italia_gastos_de_gestion = $variation_italia_gastos_de_gestion[$key];
            $up_inv_variation->_italia_precio_de_transporte = $variation_italia_transport_price[$key];

            $up_inv_variation->sku = $variation_sku[$key];
            $up_inv_variation->parent_sku = $product->sku;
            $up_inv_variation->save();

            $up_additional_variation = AdditionalField::where('sku', $old_sku)->first();
            $up_additional_variation->sku = $request->variation_sku[$key];
            $up_additional_variation->parent_sku = $request->sku;
            $up_additional_variation->reference = $request->variation_reference[$key];
            $up_additional_variation->cash_on_delivery = isset($request->cash_on_delivery) ? $request->cash_on_delivery:null;
            $up_additional_variation->volume = $request->variation_volumen[$key];
            $up_additional_variation->multiple = $request->variation_multiplo[$key];
            $up_additional_variation->barcode = $request->variation_barcode[$key];
            $up_additional_variation->supplier_purchase_units = $request->variation_supplier_units[$key];

            $up_additional_variation->type_management_stock = $request->variation_management_type[$key]; //Tipo de gestión de stock
            $up_additional_variation->delivery_place_out_stock = $request->variation_days_without_stock[$key]; //Plazo de entrega sin stock
            $up_additional_variation->supplier_stock = $request->variation_supplier_stock[$key]; //Stock del proveedor
            $up_additional_variation->stock_local = $request->variation_stock_local[$key]; //Stock local
            $up_additional_variation->prox_stock = $request->variation_proxima_entrada_de_stock[$key]; //Proxima entrada de stock
            $up_additional_variation->date_prox_stock = $request->variation_date_next_stock[$key]; //Fecha proxima entrada stock
            $up_additional_variation->min_amount = $request->variation_min_quantity[$key]; //Stock mínimo

            $up_additional_variation->save();

            $this->notification_stock($request, $product->sku, $variation_id, $key);
         }
      }

      if ($product->product_type == "variable" && $product->images == NULL) {
         $variations_prod = Variation::where("parent_sku", $product->sku)->get();
         foreach ($variations_prod as $key => $var) {
            if ($var->images) {
               $prod_img = $var->images;
               $product->images = $prod_img;
               $product->save();
               break;
            }
         }
      }

      return redirect("products/$id/edit");
   }

   /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  string  $sku
    * @param  int  $variation_id
    * @return \Illuminate\Http\Response
    */
   public function notification_stock(Request $request, $sku, $variation_id=null, $key=null){
      if (isset($variation_id)) {
         $supplier_stock = isset($request->variation_supplier_stock[$key]) ? floatval($request->variation_supplier_stock[$key]) : 0;
         $stock_local = isset($request->variation_stock_local[$key]) ? floatval($request->variation_stock_local[$key]) : 0;
         $stock = $supplier_stock + $stock_local;
      } else {
         $supplier_stock = isset($request->supplier_stock) ? floatval($request->supplier_stock) : 0;
         $stock_local = isset($request->stock_local) ? floatval($request->stock_local) : 0;
         $stock = $supplier_stock + $stock_local;
      }

      if ($stock > 0) {
         if (isset($variation_id)) {
            $contacts = Contact::where("message", "like", '%"'. $sku .'"%')
               ->where("message", "like", '%"'. $variation_id .'"%')
               ->where("type_contact", 6)
               ->where("confirmed", 0)
               ->get();
         } else {
            $contacts = Contact::where("message", "like", '%"'. $sku .'"%')
               ->where("type_contact", 6)
               ->where("confirmed", 0)
               ->get();
         }

         $contactController = new ContactController();

         foreach ($contacts as $contact) {
            $contactController->send_notification_stock($request, $contact->email, $contact->id);
         }
      }
   }

   public function updateProductImages()
   {
      $productsNotImageNull = Product::where('product_type', 'variable')->whereNotNull('images')->get();

      foreach ($productsNotImageNull as $key => $product) {
         $prodImages = explode(',', $product->images);

         foreach ($prodImages as $key => $img) {
         $response = Http::get($img);

         if ($response->status() === 404) {

            $product->images = NULL;
            $product->save();
         }
         }
      }

      Product::where('product_type', 'variable')
         ->whereNull('images')
         ->get()
         ->each(function ($product) {
         $variations = Variation::where('parent_sku', $product->sku)->get();
         foreach ($variations as $variation) {
            if ($variation->images) {
               $product->images = $variation->images;
               $product->save();
               break;
            }
         }
         });

      return response()->json(['message' => 'Solicitud recibida correctamente']);
   }

   /**
      * Vincular the image the product.
      *
      * @return \Illuminate\Http\Response
      */
   public function updateProductImage(Request $request)
   {
      $response = false;
      $message = "Imagen vinculada satisfactoriamente!";

      try {
         $products = Product::where('id', $request->id)->get();

         foreach ($products as $product) {
            if(!is_null($product->images) && !empty($product->images)) {
               $res_images = $product->images.",/library-images/{$request->name}";
            } else {
               $res_images = "/library-images/{$request->name}";
            }

            Product::where('id', $request->id)->update(["images" => $res_images]);
            $response = false;
         }
      } catch (Exception $e) {
         $response = false;
         $message = $e->getMessage();
      }

      return response()->json([
         'response' => $response,
         "message" => $message,
      ]);
   }

   /**
      * Vincular the image the variation.
      *
      * @return \Illuminate\Http\Response
      */
   public function updateVariationImage(Request $request)
   {
      $response = false;
      $message = "Imagen vinculada satisfactoriamente!";

      try {
         $variations = Variation::where('id', $request->id)->get();

         foreach ($variations as $variation) {
            if(!is_null($variation->images) && !empty($variation->images)) {
               $res_images = $variation->images.",/library-images/{$request->name}";
            } else {
               $res_images = "/library-images/{$request->name}";
            }

            Variation::where('id', $request->id)->update(["images" => $res_images]);

            $response = false;
         }
      } catch (Exception $e) {
         $response = false;
         $message = $e->getMessage();
      }

      return response()->json([
         'response' => $response,
         "message" => $message,
      ]);
   }

   /**
      * Vincular the image the variation.
      *
      * @return \Illuminate\Http\Response
      */
   public function updateVariationPosition(Request $request)
   {
      $library_images_var = [];
      $response = false;
      $message = "Posición actualizada satisfactoriamente!";
      $html = '';

      try {
         $variation = Variation::where('id', $request->variation_id)->first();

         if(isset($variation)){
            Variation::where('position', $request->new_position)
               ->where('parent_sku', $variation->parent_sku)
               ->update(["position" => $request->position]);

            $variation->update(["position" => $request->new_position]);

            $variations = Variation::where('parent_sku', $variation->parent_sku)
               ->orderBy('parent_sku', 'asc')
               ->orderBy('position', 'asc')
               ->orderBy('sku', 'asc')
               ->get();

            if (file_exists(public_path('library-images/'))){
               $files = File::allFiles(public_path('library-images/'));

               foreach($variations as $var){
                  $sku = $var->sku;
                  $liv = array_filter($files, function($img) use($sku) {
                     return str_contains($img->getRelativePathName(), $sku);
                  });
                  $library_images_var = array_merge($library_images_var, $liv);
               }
            }

            $product = Product::where("sku", $variation->parent_sku)->first();

            $html = view('products.edit.variations', [
               'product' => $product,
               'variations' => $variations,
               'library_images_var' => $library_images_var,
            ])->render();

            $response = true;
         } else {
            $message = "Error en la actualización de la posición!";
            $response = false;
         }
      } catch (Exception $e) {
         $message = $e->getMessage();
         $response = false;
      }

      return response()->json([
         'response'=> $response,
         'message'=> $message,
         'html'=> $html,
      ]);
   }

   /**
      * Remove the specified resource from storage.
      *
      * @return \Illuminate\Http\Response
      */
   public function destroy($product, Request $request)
   {
      $product = Product::where("id", $product)->first();
      $product->delete();
      Inventory::where('sku', $product->sku)->first()->delete($request->all());
      AdditionalField::where('id', $product->additional_id)->first()->delete($request->all());

      return back();
   }

   public function clearView()
   {
      ViewEdit::query()->where('user_id', Auth::user()->id)->getQuery()->delete();
      Aditional::query()->where('user_id', Auth::user()->id)->getQuery()->delete();
      Category::query()->where('user_id', Auth::user()->id)->getQuery()->delete();
      Option::query()->where('user_id', Auth::user()->id)->getQuery()->delete();

      return redirect('/products')->with('success', 'All good!');
   }

   public function export()
   {
      return Excel::download(new ProductExport, 'Ejemplo Productos Simples.csv');
   }

   private function storeImage($request, $name)
   {
      return $name->move(public_path('images/banners'), $name->getClientOriginalName());
   }

    public function addVariationImages(Request $request)
    {

        $product = Product::findOrFail($request->product_id);
        $variation = Variation::findOrFail($request->variation_id);
        $file = $request->file('file');
        $extension = 'webp'; // Forzamos formato optimizado

        $slug = $product->name
            ? strtolower(Str::slug($variation->sku))
            : pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        $date = Carbon::now()->format('Y') . '/' . Carbon::now()->format('m');
        $baseFileName = $slug . '.' . $extension;

        $galleryPath = public_path('/library-images/');
        File::ensureDirectoryExists($galleryPath);

        $FileName = $baseFileName;
        $counter = 1;
        while (File::exists($galleryPath . '/' . $FileName)) {
            $FileName = $slug . '-' . $counter . '.' . $extension;
            $counter++;
        }

        // Procesamos la imagen
        $img = Image::make($file->getRealPath())
            ->resize(800, 800, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->encode('webp', 75); // calidad ajustable

        // Guardamos la imagen optimizada
        $img->save($galleryPath . '/' . $FileName);

        $path_image = '/library-images/' . $FileName;

        // Agregamos la imagen a la variación
        if ($variation->images) {
            $imagesArray = explode(',', $variation->images);
            if (!in_array($path_image, $imagesArray)) {
                $imagesArray[] = $path_image;
                $variation->images = implode(',', $imagesArray);
            }
        } else {
            $variation->images = $path_image;
        }

        $variation->save();

        return response()->json(['success' => $FileName]);
    }


    public function addProductsImages(Request $request)
    {
        $product_id = $request->input('product_id');
        $product = Product::where("id", $product_id)->firstOrFail();

        $image = $request->file('file');
        $extension = 'webp'; // forzamos formato optimizado

        // Nombre base
        if ($product->name) {
            $slug = Str::slug($product->sku);
            $slug = strtolower($slug);
            $baseFileName = $slug . '.' . $extension;
        } else {
            $baseFileName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME) . '.' . $extension;
            $slug = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
        }

        // Carpeta de destino
        $galleryPath = public_path('/library-images/');
        File::ensureDirectoryExists($galleryPath);

        // Verificar si ya existe un archivo con ese nombre
        $FileName = $baseFileName;
        $counter = 1;
        while (File::exists($galleryPath . '/' . $FileName)) {
            $FileName = $slug . '-' . $counter . '.' . $extension;
            $counter++;
        }

        // Redimensionar y optimizar
        $img = Image::make($image)
            ->resize(800, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->encode('webp', 75); // puedes ajustar calidad

        // Guardar imagen optimizada
        $img->save($galleryPath . '/' . $FileName);

        // Guardar en base de datos
        $path_image = "/library-images/" . $FileName;
        if ($product->images) {
            $repeatImages = explode(',', $product->images);
            if (!in_array($path_image, $repeatImages)) {
                $product->images = $product->images . "," . $path_image;
            }
        } else {
            $product->images = $path_image;
        }
        $product->save();

        return response()->json(['success' => $FileName]);
    }

    public function addProductsPDFS(Request $request)
    {
        $date = Carbon::now()->format('Y') . '/' . Carbon::now()->format('m');
        $file = $request->file('file');

        // Generar un nombre único por seguridad
        $slug = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $uniqueName = $slug . '-' . uniqid() . '.pdf';

        $directory = public_path('pdfs/products/' . $date);
        File::ensureDirectoryExists($directory);

        $file->move($directory, $uniqueName);
        $path_pdf = '/pdfs/products/' . $date . '/' . $uniqueName;

        $product = Product::findOrFail($request->product_id);

        if ($product->pdfs) {
            $existingPDFs = explode(',', $product->pdfs);
            if (!in_array($path_pdf, $existingPDFs)) {
                $product->pdfs .= ',' . $path_pdf;
            }
        } else {
            $product->pdfs = $path_pdf;
        }

        $product->save();

        return response()->json(['success' => $uniqueName]);
    }



    public function deleteImageGallery(Request $request)
   {
      $array_position = $request->input('array_key');
      $product_id = $request->input('product_id');
      $product = Product::findOrFail($product_id);
      $imagenes = explode(',', $product->images); // Convertir la cadena de imágenes en un arreglo

      if ($array_position !== false) {
         array_splice($imagenes, $array_position, 1);
         $newArray = implode(',', $imagenes);
         $product->update(['images' => $newArray]);

         return response()->json(['mensaje' => 'Imagen eliminada correctamente.']);
      } else {
         // Si no se encontró la imagen en la lista, retornar un error
         return response()->json(['mensaje' => 'La imagen no se encontró en la lista de imágenes.']);
      }
   }

   public function deleteImagePrimary(Request $request)
   {
      $product_id = $request->input('product_id');
      $product = Product::findOrFail($product_id);

      if ($product !== false) {
         $product->clearMediaCollection('featured_image');

         return response()->json(['mensaje' => 'Imagen eliminada correctamente.']);
      } else {
         // Si no se encontró la imagen en la lista, retornar un error
         return response()->json(['mensaje' => 'La imagen no se encontró en la lista de imágenes.']);
      }
   }

   public function deleteImagePDF(Request $request)
   {
      $array_position = $request->input('array_key');
      $product_id = $request->input('product_id');
      $product = Product::findOrFail($product_id);

      $pdfs = explode(',', $product->pdfs); // Convertir la cadena de imágenes en un arreglo

      if ($array_position !== false) {
         array_splice($pdfs, $array_position, 1);
         $newArray = implode(',', $pdfs);
         $product->update(['pdfs' => $newArray]);

         return response()->json(['mensaje' => 'Imagen eliminada correctamente.']);
      } else {
         // Si no se encontró la imagen en la lista, retornar un error
         return response()->json(['mensaje' => 'La imagen no se encontró en la lista de imágenes.']);
      }
   }

   public function deleteVariation($id)
   {
      $variation = Variation::find($id);
      $variation->delete();

      return response()->json(['message' => 'Valor de eliminado con éxito']);
   }

   public function deleteImageGalleryVariation(Request $request)
   {
      $array_position_var = $request->input('array_key_var');
      $variation_id = $request->input('var_id');
      $variation = Variation::findOrFail($variation_id);

      $imagenes_variations = explode(',', $variation->images); // Convertir la cadena de imágenes en un arreglo

      if ($array_position_var !== false) {
         array_splice($imagenes_variations, $array_position_var, 1);
         $newArrayVariations = implode(',', $imagenes_variations);
         $variation->update(['images' => $newArrayVariations]);

         return response()->json(['mensaje' => 'Imagen eliminada correctamente.']);
      } else {
         // Si no se encontró la imagen en la lista, retornar un error
         return response()->json(['mensaje' => 'La imagen no se encontró en la lista de imágenes.']);
      }
   }

   public function updateStatus(Request $request)
   {
      $product = Product::find($request->input('product'));
      $product->publish = $request->input('published');
      $product->save();

      return redirect("products/".$request->input('product')."/edit");
   }

   public function updateStatusVariation(Request $request)
   {
      $variation = Variation::find($request->input('variation'));
      $variation->publish = intval($request->input('published'));
      $variation->save();

      return response()->json([
         'mensaje' => 'Variación despublicada satisfactoriamente.',
         'value' => true
      ]);
   }

   public function updateProductPrices(Request $request, $id)
   {
      $products = Product::get();

      foreach ($products as $key => $product) {
         $inventory = Inventory::where("sku", $product->sku)->first();
         $costePrecio = str_replace(',', '.', $inventory->precio_de_costo);
         $ventaPrecio = str_replace(',', '.', $inventory->regular_price);
         $ofertaPrecio = str_replace(',', '.', $inventory->sale_price);
         $franciaPrecio = str_replace(',', '.', $inventory->_francia_regular_price);
         $franciaPrecioOferta = str_replace(',', '.', $inventory->_francia_sale_price);
         $portugalPrecio = str_replace(',', '.', $inventory->_portugal_regular_price);
         $portugalPrecioOferta = str_replace(',', '.', $inventory->_portugal_sale_price);
         $belgicaPrecio = str_replace(',', '.', $inventory->_belgica_regular_price);
         $belgicaPrecioOferta = str_replace(',', '.', $inventory->_belgica_sale_price);
         $dinamarcaPrecio = str_replace(',', '.', $inventory->_dinamarca_regular_price);
         $dinamarcaPrecioOferta = str_replace(',', '.', $inventory->_dinamarca_sale_price);
         $irlandaPrecio = str_replace(',', '.', $inventory->_irlanda_regular_price);
         $irlandaPrecioOferta = str_replace(',', '.', $inventory->_irlanda_sale_price);
         $margen = ($ventaPrecio - $costePrecio) / $ventaPrecio;

         $problemPrices = 0;

         if (
         floatval($costePrecio) > floatval($ventaPrecio)
         || floatval($ofertaPrecio) > floatval($ventaPrecio)
         || floatval($franciaPrecio) < floatval($ventaPrecio)
         || floatval($franciaPrecioOferta) > floatval($franciaPrecio)
         || floatval($portugalPrecio) < floatval($ventaPrecio)
         || floatval($portugalPrecioOferta) > floatval($portugalPrecio)
         || floatval($belgicaPrecio) < floatval($ventaPrecio)
         || floatval($belgicaPrecioOferta) > floatval($belgicaPrecio)
         || floatval($dinamarcaPrecio) < floatval($ventaPrecio)
         || floatval($dinamarcaPrecioOferta) > floatval($dinamarcaPrecio)
         || floatval($irlandaPrecio) < floatval($ventaPrecio)
         || floatval($irlandaPrecioOferta) > floatval($irlandaPrecio)
         || floatval($margen) < 0.19
         ) {
         $problemPrices = 1;
         }
      }

      // Resto del código del controlador
      return response()->json(['message' => 'Solicitud recibida correctamente']);
   }

   public function obtenerProductosSinInventario()
   {
      $productosSinInventario = Product::whereNotIn('sku', function ($query) {
         $query->select('sku')
         ->from('inventories');
      })->get();

      foreach ($productosSinInventario as $key => $prod) {
         print_r($prod->id . " , ");
      }

      die();

      return $productosSinInventario;
   }

   public function calculateCompletionPercentage(Product $product)
   {
      // Lista de campos requeridos en la tabla de productos
      $requiredFields = [
         'name',
         'images',
         'short_description',
         'description',
         'supplier_id',
         'brand_id',
      ];

      if ($product->product_type == 'simple') {
         array_push($requiredFields, "weight");
         array_push($requiredFields, "additional_reference");
      }

      $totalFields = count($requiredFields) + 4;

      // Verificar si 'problem_price' es igual a 0 y tratarlo como un porcentaje
      $inventory = Inventory::where("sku", $product->sku)->first();

      $completedFields = 0;

      foreach ($requiredFields as $field) {
         if (!empty($product->$field)) {
            $completedFields++;
         }
      }

      if ($product->product_type == 'variable') {
         $totalFields = count($requiredFields) + 1; // Se incluyen los campos requeridos y 'problem_price'

         if($product->sku === "PalmeraKentiaAndu") {
            $allVariationsHaveWeight = true;
         }

         // Si el producto es variable, verificar si todas las variaciones tienen peso definido
         $variations = Variation::where('parent_sku', $product->sku)->get();

         // Verificar si todas las variaciones tienen peso definido
         $allVariationsHaveWeight = true;
         $allVariationsHaveReference = true;
         $allVariationsHaveRegularPrice = true;
         $allVariationsHavePrecioCosto = true;

         foreach ($variations as $variation) {
            if (empty($variation->weight)) {
               $allVariationsHaveWeight = false;
               break;
            }

            $inventory = Inventory::where('id', $variation->inventory_id)->first();
            if (empty($inventory->referencia)) {
               $allVariationsHaveReference = false;
               break;
            }
            if (empty($inventory->regular_price)) {
               $allVariationsHaveRegularPrice = false;
               break;
            }
            if (empty($inventory->precio_de_costo)) {
               $allVariationsHavePrecioCosto = false;
               break;
            }
         }

         // Si todas las variaciones tienen peso definido, sumar al completado
         if ($allVariationsHaveWeight) {
            $completedFields++;
         }
         if ($allVariationsHaveReference) {
            $completedFields++;
         }

         if ($allVariationsHaveRegularPrice) {
            $completedFields++;
         }
         if ($allVariationsHavePrecioCosto) {
            $completedFields++;
         }
      } else {
         // Si el producto no es variable, agregar el campo 'weight' del producto principal
         $completedFields += !empty($product->weight) ? 1 : 0;

         if (!empty($inventory->regular_price)) {
            $completedFields += 1;
         }
         if (!empty($inventory->precio_de_costo)) {
            $completedFields += 1;
         }
      }

      // Verificar si 'problem_price' es igual a 0 y sumarlo al completado
      if ($inventory->problem_price == 0) {
         $completedFields++;
      }

      // Calcular el porcentaje de completitud
      if ($product->product_type == 'variable' && $allVariationsHaveWeight) {
         $totalFields++; // Solo se incluye la completitud de las variaciones si todas tienen peso definido
      }

      if ($product->product_type == 'variable' && $allVariationsHaveReference) {
         $totalFields++; // Solo se incluye la completitud de las variaciones si todas tienen peso definido
      }

      if ($product->product_type == 'variable' && $allVariationsHaveRegularPrice) {
         $totalFields++; // Solo se incluye la completitud de las variaciones si todas tienen peso definido
      }

      if ($product->product_type == 'variable' && $allVariationsHavePrecioCosto) {
         $totalFields++; // Solo se incluye la completitud de las variaciones si todas tienen peso definido
      }

      return ($completedFields / $totalFields) * 100;
   }

   public function getProductID($wooid)
   {
      $product = Product::where('id', $wooid)->first();

      if ($product) {
         return response()->json(['product_id' => $product->id]);
      } else {
         return response()->json(['error' => 'Product no encontrado'], 404);
      }
   }

   public function getProduct($id)
   {
      $product = new Product();
      $response = $product::where('id', $id)->get();

      if ($response) {
         return response()->json($response);
      } else {
         return response()->json(['error' => 'Product no encontrado'], 404);
      }
   }

   /**
      * Display a listing of the resource.
      */
   public function getBanner($offset = 1, $limit = 3)
   {
      $products = Product::latest('products.created_at')
         ->select(
            'products.id',
            'products.name',
            'products.sku',
            'seo',
            'products.images',
            'products.short_description',
            'products.product_type'
         )
         ->where("products.publish", 1)
         ->offset($offset)
         ->limit($limit)
         ->cursor()
         ->remember(600);

      return json_encode($products);
   }

   /**
    * Display a listing all of the products.
    *
    */
   public function getProductsHome()
   {
      $products = Product::latest()
         ->select('products.id', 'products.name', 'products.short_description', 'products.created_at', 'products.updated_at',
            'variations.id as variations_id', 'variations.name as variations_name', 'variations.short_description',
            'variations.images',
            'inventories.regular_price', 'inventories.sale_price')
         ->join('inventories', 'inventories.parent_sku', '=', 'products.sku')
         ->leftJoin('variations', 'variations.sku', '=', 'inventories.sku')
         ->where("products.publish", 1)
         ->cursor()
         ->remember(600);

      return json_encode($products);
   }

   /**
    * Display a listing of the products.
   *
   */
   public function getFeaturedProducts(Request $request, $offset = 1, $limit = 9)
   {
      if ( $request->offset === null ) {
         $max = count(Product::all());
         $offset = random_int(1, $max-10);
      } else {
         $offset = $request->offset;
      }
      if ( isset($request->limit) ) $limit = $request->limit;

      $products = Product::latest('products.created_at')
         ->select('products.id', 'products.name', 'products.seo', 'products.sku',
            'products.images', 'products.short_description', 'products.product_type')
         ->where("products.publish", 1)
         ->offset($offset)
         ->limit($limit)
         ->cursor()
         ->remember(600);

      $response = [];

      foreach ($products as $item) {
         $sale_price = 0;
         $regular_price = 0;

         if ($item->product_type == "variable") {
            $variation = Product::latest("products.created_at")
               ->select('inventories.regular_price', 'inventories.sale_price')
               ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
               ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
               ->where("products.sku", $item->sku)
               ->orderByRaw("cast(inventories.regular_price as float) asc")
               ->first();

            if (isset($variation)) {
               if (isset($variation->regular_price)) {
                  if (isset($variation->sale_price)) {
                     $sale_price = floatval(str_replace(",", ".", $variation->sale_price));
                     $regular_price = floatval(str_replace(",", ".", $variation->regular_price));
                  } else {
                     $regular_price = floatval(str_replace(",", ".", $variation->regular_price));
                  }
               }
            }

         } elseif ($item->product_type == "simple") {
            $product = Product::latest("products.created_at")
               ->select('inventories.regular_price', 'inventories.sale_price')
               ->leftJoin('inventories', 'inventories.sku', '=', 'products.sku')
               ->where("products.sku", $item->sku)
               ->first();

            if (isset($product)) {
               if (isset($product->regular_price)) {
                  if (isset($product->sale_price)) {
                     $sale_price = floatval(str_replace(",", ".", $product->sale_price));
                     $regular_price = floatval(str_replace(",", ".", $product->regular_price));
                  } else {
                     $regular_price = floatval(str_replace(",", ".", $product->regular_price));
                  }
               }
            }
         }

         if (($sale_price + $regular_price) > 0) {
            array_push($response, [
               'id' => $item->id,
               'sku' => $item->sku,
               'seo' => $item->seo,
               'name' => $item->name,
               'short_description' => $item->short_description,
               'product_type' => $item->product_type,
               'images' => $item->images,
               'sale_price' => $sale_price,
               'regular_price' => $regular_price
            ]);
         }
      }

      return json_encode($response);
   }

   /**
      * Display a listing of the resource.
      *
      */
   public function topTrendingProducts()
   {
      $max = count(Product::all());
      $offset = random_int(100, $max-100);

      $products = Product::latest('products.created_at')
         ->select(
            'products.id', 'products.sku', 'products.seo', 'products.name',
            'products.short_description', 'products.product_type', 'products.images',
         )
         ->where("products.publish", 1)
         ->offset($offset)
         ->limit(4)
         ->get();

      $response = [];

      foreach ($products as $item) {
         $sale_price = 0;
         $regular_price = 0;

         if ($item->product_type == "variable") {
            $variation = Product::latest("products.created_at")
               ->select('inventories.regular_price', 'inventories.sale_price')
               ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
               ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
               ->where("products.sku", $item->sku)
               ->orderByRaw("cast(inventories.regular_price as float) asc")
               ->first();

            if (isset($variation)) {
               if (isset($variation->regular_price)) {
                  if (isset($variation->sale_price)) {
                     $sale_price = floatval(str_replace(",", ".", $variation->sale_price));
                     $regular_price = floatval(str_replace(",", ".", $variation->regular_price));
                  } else {
                     $regular_price = floatval(str_replace(",", ".", $variation->regular_price));
                  }
               }
            }

         } elseif ($item->product_type == "simple") {
            $product = Product::latest("products.created_at")
               ->select('inventories.regular_price', 'inventories.sale_price')
               ->leftJoin('inventories', 'inventories.sku', '=', 'products.sku')
               ->where("products.sku", $item->sku)
               ->first();

            if (isset($product)) {
               if (isset($product->regular_price)) {
                  if (isset($product->sale_price)) {
                     $sale_price = floatval(str_replace(",", ".", $product->sale_price));
                     $regular_price = floatval(str_replace(",", ".", $product->regular_price));
                  } else {
                     $regular_price = floatval(str_replace(",", ".", $product->regular_price));
                  }
               }
            }
         }

         if (($sale_price + $regular_price) > 0) {
            array_push($response, [
               'id' => $item->id,
               'sku' => $item->sku,
               'seo' => $item->seo,
               'name' => $item->name,
               'short_description' => $item->short_description,
               'product_type' => $item->product_type,
               'images' => $item->images,
               'sale_price' => $sale_price,
               'regular_price' => $regular_price
            ]);
         }
      }

      return response()->json($response);
   }

   /**
      * Display a listing of the resource.
      *
      */
   public function topTrendingProductsHtml(Request $request) {
      $coin = $request->coin;
      $locale = $request->locale;
      $category_id = $request->category_id == '*' ? '' : $request->category_id;
      $appurl = $request->appurl;

      $products = Product::latest('products.created_at')
         ->select('products.id', 'products.name', 'products.short_description', 'products.sku',
                  'products.product_type', 'products.images', 'products.seo',
                  'cat1.id as cat1_id', 'cat1.name as cat1_name',
                  'cat2.id as cat2_id', 'cat2.name as cat2_name',
                  'cat3.id as cat3_id', 'cat3.name as cat3_name',
                  DB::raw('if ( isnull(cat3.id), if ( isnull(cat2.id), cat1.id, cat2.id ), cat3.id ) as cat_id'),
                  DB::raw('if ( isnull(cat3.name), if ( isnull(cat2.name), cat1.name, cat2.name ), cat3.name ) as cat_name'),
                  'inventories.regular_price', 'inventories.sale_price',
                  'inv.regular_price as inv_regular_price', 'inv.sale_price as inv_sale_price')
         ->leftJoin('categories as cat1', 'cat1.id', '=', DB::raw("json_extract(replace(products.categories_id,'\"',''), '$[0]')"))
         ->leftJoin('categories as cat2', 'cat2.id', '=', 'cat1.parent_id')
         ->leftJoin('categories as cat3', 'cat3.id', '=', 'cat2.parent_id')
         ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
         ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
         ->leftJoin('inventories as inv', 'inv.sku', '=', 'products.sku')
         ->where('cat3.id', 'like', '%' . $category_id . '%')
         ->where("products.publish", 1)
         ->groupBy('products.sku')
         ->limit(4)
         ->cursor()
         ->remember(600);

      $html= '';
      foreach ( $products as $item ) {
         $stock = "";

         if (is_null($item->stock_local)) {
            $stock .= '<div class="alert alert-warning mb-0 py-0 px-1 text-sm" role="alert">Agotado</div>';
         } else {
            if ($item->stock_local == 0) $stock .= '<div class="alert alert-warning mb-0 py-0 px-1 text-sm" role="alert">Agotado</div>';
               else $stock .= '<div class="alert alert-success mb-0 py-0 px-1 text-sm" role="alert">Hay stock</div>';
         }

         $image = "";
         if (is_null($item['images']) || $item['images'] === ""){
            $image = env('URL_STORE') . "/assets/img/products/product-trans.png";
         } else {
            if (strpos($item['images'], ",") === false){
               $image = env('APP_URL') . trim($item['images']);
            } else {
               $image = env('APP_URL') . explode(",", trim($item['images']))[0];
            }
         }

         if($item->product_type == "variable") {
            $regular_price = $item->regular_price;
            $sale_price = $item->sale_price;
         } else {
            $regular_price = $item->inv_regular_price;
            $sale_price = $item->inv_sale_price;
         }

         $html.= '<div class="col-xxl-3 col-lg-4 col-md-6 col-sm-10 filter_item sea_food">';
            $html.= '<div class="vertical-product-card rounded position-relative shadow py-3">';
               $html.= '<div class="thumbnail position-relative text-center bg-white">';
                  $html.= '<a href="'.$appurl.'/details/'.$item['seo'].'/0">';
                     $html.= '<img src="'.$image.'" alt="'.$item['name'].'" class="img-fluid" style="width:278px; height:206px;">';
                  $html.= '</a>';
                  $html.= '<div class="product-btns position-absolute d-flex gap-2 flex-column">';
                     $html.= '<a href="javascript:void(0)" onclick="quickview_js(\''.$this->baseUrl.'\','.$item['id'].', \''.$coin.'\', \''.$locale.'\')" data-bs-toggle="modal" class="rounded-btn">';
                        $html.= '<i class="fa-regular fa-eye"></i>';
                     $html.= '</a>';
                  $html.= '</div>';
               $html.= '</div>';
               $html.= '<div class="card-content px-3 py-0 mb-0 text-center">';
                  $html.= '<a href="'.$appurl.'/details/'.$item['seo'].'/0" class="card-title fw-bold d-block my-2" style="height: 50px;">';
                     $html.= ''.$item['name'].'';
                  $html.= '</a>';
                  $html.= '<div class="pricing mt-2 mb-6">';
                  if (isset($regular_price)) {
                     if (isset($sale_price)) {
                        $html.= '<span class="fw-bold text-primary">'.NumberFormatter::create($locale, NumberFormatter::CURRENCY)->formatCurrency(str_replace(',', '.', $sale_price), $coin).'</span>';
                        $html.= '<span class="fw-bold deleted ms-1">'.NumberFormatter::create($locale, NumberFormatter::CURRENCY)->formatCurrency(str_replace(',', '.', $regular_price), $coin).'</span>';
                     } else {
                        $html.= '<span class="fw-bold text-primary">'.NumberFormatter::create($locale, NumberFormatter::CURRENCY)->formatCurrency(str_replace(',', '.', $regular_price), $coin).'</span>';
                     }
                  } else {
                     $html.= '<span class="fw-bold text-primary">'.NumberFormatter::create($locale, NumberFormatter::CURRENCY)->formatCurrency(str_replace(',', '.', '0'), $coin).'</span>';
                  }
                  $html.= '</div>';
                  $html.= '<div class="mt-2 d-flex justify-content-center px-0">';
                     $html.= '<a href="'.$appurl.'/details/'.$item['seo'].'" class="btn btn-sm btn-outline-success">';
                        $html.= $request->shopnow.' <span class="ms-1"><i class="fa-solid fa-arrow-right"></i></span>';
                     $html.= '</a>';
                  $html.= '</div>';
               $html.= '</div>';
            $html.= '</div>';
         $html.= '</div>';
      }

      return $html;
   }

   /**
    * Display product data
    * Developed by Engineer López Richard in March 13, 2024
    *
    * @return \Illuminate\Http\Response
    */
   public function getDataProduct(Request $request)
   {
      $product = Product::select("product_type")->where("sku", $request->product_id)->first();

      $query = Product::latest()
         ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
         ->join('brands', 'brands.id', '=', 'products.brand_id')
         ->where('products.id', '=', $request->product_id)
         ->where("products.publish", 1);

      if ($product->product_type === "variable"){
         $query->where("variations.publish", 1);
      }

      if ($product->product_type === "variable"){
         $query->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku');
         $query->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id');
         $query->leftjoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id');
      }

      if ($product->product_type === "simple"){
         $query->leftJoin('inventories', 'inventories.sku', '=', 'products.sku');
         $query->leftJoin('additional_fields', 'additional_fields.id', '=', 'products.additional_id');
      }

      $products = $query->select(
         DB::raw('DISTINCT products.*'),
         'suppliers.name as supplier_name', 'brands.name as brand_name',
         'inventories.problem_price as problem_price', 'inventories.regular_price',
         'inventories.sale_price', 'inventories.precio_de_costo',
         'additional_fields.reference as additional_reference',
         'additional_fields.barcode as additional_barcode',
         'additional_fields.type_management_stock',
         'additional_fields.delivery_place_out_stock',
         'additional_fields.supplier_stock',
         'additional_fields.stock_local',
         'additional_fields.prox_stock',
         'additional_fields.date_prox_stock',
         'additional_fields.min_amount',
         'additional_fields.max_amount',
         'brands.publish as brand_publish'
      );

      if ($product->product_type === "variable"){
         $products->addSelect(
            'variations.id as variations_id', 'variations.name as variations_name',
            'variations.attributes as variations_attr', 'variations.variations as variations_variat',
            'variations.images as variations_images', 'variations.short_description as variations_description'
         );
      }

      return response()->json($products->get());
   }

   /**
    * Display product data
    * Developed by Engineer López Richard in March 13, 2024
    *
    * @return \Illuminate\Http\Response
    */
   public function getDataProductSku(Request $request)
   {
      $product = Product::select("product_type")->where("sku", $request->sku)->first();

      $query = Product::latest()
         ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
         ->join('brands', 'brands.id', '=', 'products.brand_id')
         ->join('logistics_groups', 'logistics_groups.id', '=', 'brands.logistic_group')
         ->where('products.sku', $request->sku)
         ->where("products.publish", 1);

      if ($product->product_type === "variable"){
         $query->where("variations.publish", 1);
      }

      if ($product->product_type === "variable"){
         $query->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku');
         $query->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id');
         $query->leftjoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id');
      }

      if ($product->product_type === "simple"){
         $query->leftJoin('inventories', 'inventories.sku', '=', 'products.sku');
         $query->leftJoin('additional_fields', 'additional_fields.id', '=', 'products.additional_id');
      }

      $products = $query->select(
            DB::raw('DISTINCT products.*'),
            'suppliers.name as supplier_name', 
            'brands.name as brand_name',
            'logistics_groups.name as logistics_group_name', 
            'logistics_groups.id as logistics_group_id',
            'inventories.problem_price as problem_price', 'inventories.regular_price',
            'inventories.sale_price', 'inventories.precio_de_costo',
            'additional_fields.reference as additional_reference',
            'additional_fields.barcode as additional_barcode',
            'additional_fields.type_management_stock',
            'additional_fields.delivery_place_out_stock',
            'additional_fields.supplier_stock',
            'additional_fields.stock_local',
            'additional_fields.prox_stock',
            'additional_fields.date_prox_stock',
            'additional_fields.min_amount',
            'additional_fields.multiple',
            'additional_fields.max_amount',
            'brands.publish as brand_publish'
      );

      if ($product->product_type === "variable"){
         $products->addSelect(
            'variations.id as variations_id', 
            'variations.sku as variations_sku', 
            'variations.name as variations_name',
            'variations.attributes as variations_attr', 
            'variations.variations as variations_variat',
            'variations.images as variations_images', 
            'variations.short_description as variations_description'
         );
      }

      return response()->json($products->get());
   }

   /**
    * Display product related ids.
    * Developed by Engineer López Richard in March 13, 2024
    *
    * @return \Illuminate\Http\Response
    */
   public function getRelatedProductSku(Request $request){
      $product = Product::select("related_ids")->where("sku", $request->sku)->first();
      $related_ids = json_decode($product->related_ids);

      $products = Product::latest('products.created_at')
         ->select('products.id',
                  'products.sku',
                  'products.seo',
                  'products.name',
                  'products.short_description',
                  'products.product_type',
                  'products.images')
         ->where("products.publish", 1)
         ->whereIn('products.id', $related_ids)
         ->get();

      $response = [];

      foreach ($products as $item) {
         $sale_price = 0;
         $regular_price = 0;

         if ($item->product_type == "variable") {
            $variation = Product::latest("products.created_at")
               ->select('inventories.regular_price', 'inventories.sale_price')
               ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
               ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
               ->where("products.sku", $item->sku)
               ->orderByRaw("cast(inventories.regular_price as float) asc")
               ->first();

            if (isset($variation)) {
               if (isset($variation->regular_price)) {
                  if (isset($variation->sale_price)) {
                     $sale_price = floatval(str_replace(",", ".", $variation->sale_price));
                     $regular_price = floatval(str_replace(",", ".", $variation->regular_price));
                  } else {
                     $regular_price = floatval(str_replace(",", ".", $variation->regular_price));
                  }
               }
            }

         } elseif ($item->product_type == "simple") {
            $product = Product::latest("products.created_at")
               ->select('inventories.regular_price', 'inventories.sale_price')
               ->leftJoin('inventories', 'inventories.sku', '=', 'products.sku')
               ->where("products.sku", $item->sku)
               ->first();

            if (isset($product)) {
               if (isset($product->regular_price)) {
                  if (isset($product->sale_price)) {
                     $sale_price = floatval(str_replace(",", ".", $product->sale_price));
                     $regular_price = floatval(str_replace(",", ".", $product->regular_price));
                  } else {
                     $regular_price = floatval(str_replace(",", ".", $product->regular_price));
                  }
               }
            }
         }

         if (($sale_price + $regular_price) > 0) {
            array_push($response, [
               'id' => $item->id,
               'sku' => $item->sku,
               'seo' => $item->seo,
               'name' => $item->name,
               'short_description' => $item->short_description,
               'product_type' => $item->product_type,
               'images' => $item->images,
               'sale_price' => $sale_price,
               'regular_price' => $regular_price
            ]);
         }
      }

      return response()->json($response);
   }

   /**
    * Display blog related.
    *
    * @return \Illuminate\Http\Response
    */
   public function getRelatedBlogSku(Request $request){
      $product = Product::select("related_blogs")->where("sku", $request->sku)->first();
      $related_blogs = json_decode($product->related_blogs);

      $blogs = Blog::latest()
         ->select('blogs.*',
            DB::raw("replace(json_extract(blogs.categories_id, '$[0]'), '\"', '') as cat_id"),
            'blog_categories.name as categories_name')
         ->join('blog_categories', DB::raw("replace(json_extract(blogs.categories_id, '$[0]'), '\"', '')"), '=', 'blog_categories.id')
         ->whereIn('blogs.id', $related_blogs)
         ->orderBy("blogs.created_at", "desc")
         ->get();

      return response()->json([
         "data" => $blogs
      ]);
   }

   /**
    * Display product data
    * Developed by Engineer López Richard in March 13, 2024
    *
    * @return \Illuminate\Http\Response
    */
    public function getDataProductDespublic(Request $request)
    {
       $product = Product::select("product_type")->where("id", $request->product_id)->first();

       $query = Product::latest()
          ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
          ->join('brands', 'brands.id', '=', 'products.brand_id')
          ->where('products.id', '=', $request->product_id);

       if ($product->product_type === "variable"){
          $query->where("variations.publish", 1);
       }

       if ($product->product_type === "variable"){
          $query->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku');
          $query->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id');
          $query->leftjoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id');
       }

       if ($product->product_type === "simple"){
          $query->leftJoin('inventories', 'inventories.sku', '=', 'products.sku');
          $query->leftJoin('additional_fields', 'additional_fields.id', '=', 'products.additional_id');
       }

       $products = $query->select(
          DB::raw('DISTINCT products.*'),
          'suppliers.name as supplier_name', 'brands.name as brand_name',
          'inventories.problem_price as problem_price', 'inventories.regular_price',
          'inventories.sale_price', 'inventories.precio_de_costo',
          'additional_fields.reference as additional_reference',
          'additional_fields.barcode as additional_barcode',
          'additional_fields.type_management_stock',
          'additional_fields.delivery_place_out_stock',
          'additional_fields.supplier_stock',
          'additional_fields.stock_local',
          'additional_fields.prox_stock',
          'additional_fields.date_prox_stock',
          'additional_fields.min_amount',
          'additional_fields.max_amount',
          'brands.publish as brand_publish'
       );

       if ($product->product_type === "variable"){
          $products->addSelect(
            'variations.id as variations_id', 
            'variations.sku as variations_sku', 
            'variations.name as variations_name',
            'variations.attributes as variations_attr', 
            'variations.variations as variations_variat',
            'variations.images as variations_images', 
            'variations.short_description as variations_description'
          );
       }

       return response()->json($products->get());
    }

   /**
   * Display product data
   * Developed by Engineer López Richard in March 13, 2024
   *
   * @return \Illuminate\Http\Response
   */
   public function getDataProductCrm(Request $request)
   {
      $productsJoin = [];
      $product = Product::select("product_type")->where("id", $request->product_id)->first();

      if ($product->product_type === "variable"){
         $productsJoin = Product::latest()
         ->select(DB::raw('DISTINCT products.*'), 'suppliers.name as supplier_name', 'brands.name as brand_name',
            'inventories.problem_price as problem_price', 'inventories.regular_price',
            'inventories.sale_price', 'inventories.precio_de_costo',
            'variations.id as variations_id', 'variations.name as variations_name',
            'variations.attributes as variations_attr', 'variations.variations as variations_variat',
            'variations.images as variations_images',
            'additional_fields.reference as additional_reference',
            'additional_fields.barcode as additional_barcode',
            'additional_fields.type_management_stock',
            'additional_fields.delivery_place_out_stock',
            'additional_fields.supplier_stock',
            'additional_fields.stock_local',
            'additional_fields.prox_stock',
            'additional_fields.date_prox_stock',
            'additional_fields.min_amount',
            'additional_fields.max_amount',
            'brands.publish as brand_publish'
         )
         ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
         ->join('brands', 'brands.id', '=', 'products.brand_id')
         ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
         ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
         ->leftjoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id')
         ->where('products.id', '=', $request->product_id)
         ->first();
      } elseif ($product->product_type === "simple"){
         $productsJoin = Product::latest()
         ->select(DB::raw('DISTINCT products.*'), 'suppliers.name as supplier_name', 'brands.name as brand_name',
            'inventories.problem_price as problem_price', 'inventories.regular_price',
            'inventories.sale_price', 'inventories.precio_de_costo',
            'additional_fields.reference as additional_reference',
            'additional_fields.barcode as additional_barcode',
            'additional_fields.type_management_stock',
            'additional_fields.delivery_place_out_stock',
            'additional_fields.supplier_stock',
            'additional_fields.stock_local',
            'additional_fields.prox_stock',
            'additional_fields.date_prox_stock',
            'additional_fields.min_amount',
            'additional_fields.max_amount',
            'brands.publish as brand_publish'
         )
         ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
         ->join('brands', 'brands.id', '=', 'products.brand_id')
         ->leftJoin('inventories', 'inventories.sku', '=', 'products.sku')
         ->leftjoin('additional_fields', 'additional_fields.parent_sku', '=', 'products.sku')
         ->where('products.id', '=', $request->product_id)
         ->first();
      }

      return Response(json_encode($productsJoin));
   }

   /**
      * Display product data
      * Developed by Engineer López Richard in March 13, 2024
      *
      * @return \Illuminate\Http\Response
      */
   public function getProductData(Request $request)
   {
      $prod = Product::select("product_type")->where("id", $request->product_id)->first();

      $query = Product::latest()
         ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
         ->join('brands', 'brands.id', '=', 'products.brand_id')
         ->join('logistics_groups', 'logistics_groups.id', '=', 'brands.logistic_group')
         ->where('products.id', '=', $request->product_id)
         ->where("products.publish", 1);

      if ( $prod->product_type === "variable" ){
         $query->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku');
         $query->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id');
         $query->leftJoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id');
      }

      if ( $prod->product_type === "simple" ){
         $query->leftJoin('inventories', 'inventories.sku', '=', 'products.sku');
         $query->leftJoin('additional_fields', 'additional_fields.id', '=', 'products.additional_id');
      }

      $product = $query->select(
         DB::raw('DISTINCT products.*'),
         'suppliers.name as supplier_name',
         'brands.name as brand_name', 'brands.publish as brand_publish',
         'logistics_groups.name as logistics_group_name', 'logistics_groups.id as logistics_group_id',
         'inventories.problem_price as problem_price', 'inventories.regular_price',
         'inventories.sale_price', 'inventories.precio_de_costo',
         'additional_fields.reference as additional_reference', 'additional_fields.barcode as additional_barcode',
         'additional_fields.stock_local', 'additional_fields.supplier_stock');

      if ( $prod->product_type === "variable" ){
         $product->addSelect(
            'variations.id as variations_id', 'variations.name as variations_name',
            'variations.attributes as variations_attr', 'variations.variations as variations_variat',
            'variations.images as variations_images'
         );
      }

      return response()->json($product->get());
   }

   /**
      * Display product data
      * Developed by Engineer López Richard in March 13, 2024
      *
      */
   public function getProductDataHtml(Request $request)
   {
      $coin = $request->coin;
      $locale = $request->locale;
      $amount = new NumberFormatter($locale, NumberFormatter::CURRENCY);

      $product = Product::select("product_type")->where("id", $request->product_id)->first();

      $query = Product::latest()
         ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
         ->join('brands', 'brands.id', '=', 'products.brand_id')
         ->where('products.id', '=', $request->product_id)
         ->where("products.publish", 1);

      if ( $product->product_type === "variable" ){
         $query->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku');
         $query->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id');
         $query->leftJoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id');
      }

      if ( $product->product_type === "simple" ){
         $query->leftJoin('inventories', 'inventories.sku', '=', 'products.sku');
         $query->leftJoin('additional_fields', 'additional_fields.id', '=', 'products.additional_id');
      }

      $products = $query->select(
         DB::raw('DISTINCT products.*'),
         'suppliers.name as supplier_name',
         'brands.name as brand_name', 'brands.publish as brand_publish',
         'inventories.problem_price as problem_price', 'inventories.regular_price',
         'inventories.sale_price', 'inventories.precio_de_costo',
         'additional_fields.reference as additional_reference', 'additional_fields.barcode as additional_barcode',
         'additional_fields.stock_local', 'additional_fields.supplier_stock');

      if ( $product->product_type === "variable" ){
         $products->addSelect(
            'variations.id as variations_id', 'variations.name as variations_name',
            'variations.attributes as variations_attr', 'variations.variations as variations_variat',
            'variations.images as variations_images'
         );
      }

      $product = null;
      $products = $products->get();
      if( count($products)>0 ) $product = $products[0];

      $html = "";

      $quickview_product_slider = "";
      foreach ($products as $key => $row) {
         $imagen = $row->variations_images;
         if ($key == 0) $imagen = $row->images;
         $quickview_product_slider .= '
            <div class="swiper-slide text-center">
               <img src="'. env('URL_CRM').trim(explode(',', $imagen)[0]) .'" alt="'. $row->sku .'" class="img-fluid" style="height:297px;">
            </div>';
      }

      $product_thumbnail_slider= "";
      foreach ($products as $row) {
         $product_thumbnail_slider.= '
            <div class="swiper-slide product-thumb-single rounded-2 d-flex align-items-center justify-content-center">
               <img src="' . env('URL_CRM') . trim($row->variations_images) . '" alt="' . $row->sku . '" class="img-fluid" style="height:73px;">
            </div>';
      }

      $detail_desc = "";
      foreach ($products as $row) {
         $detail_desc .= '<li><span class="me-2 text-primary"><i class="fa-solid fa-circle-check"></i></span>' . $row->variations_name . '</li>';
      }

      $variations = "";
      $variations_title = "";
      if ( $product->product_type === "variable" )
      {
         foreach ( $products as $key => $row )
         {
            $checked = "";
            if ($key == 0) $checked = "checked";
            $precio = (is_null($row->sale_price) ? $row->regular_price : 0);

            if ( !is_null($row->variations_attr) )
            {
               $variations_attr = json_decode($row->variations_attr, true);
               $variations_desc = "";

               foreach ( $variations_attr as $row_attr )
               {
                  $value = "";
                  $variations_title = "";

                  $variations_desc = strval($row->variations_name);
                  $variations_title = strval($row_attr["name"]);

                  foreach ( $row_attr["value"] as $val )
                  {
                     foreach ($val as $key_ => $v)
                     {
                        if ($key_ == 0) $value .= $v;
                        if ($key_ > 0) $value .= ", " . $v;
                     }
                  }

                  $variations_desc.= strval($value)." ";
               }
               $variations.= '<li class="col-sm-12 font-variations p-0">
                                 <input type="radio" name="variation" value="'.$variations_desc.'" onclick="detail_var('.$row->variations_id.')">
                                 <label class="col-sm-12 fs-xxs px-1">'.$variations_desc.'</label>
                              </li>';
            }
            else
            {
               $variations_desc = "";
               $variations_variat = json_decode($row->variations_variat, true);

               foreach ( $variations_variat as $row_var )
               {
                  $value = "";
                  $variations_title = "";

                  foreach ( $row_var["variation"] as $val )
                  {
                     $variations_title = strval($val["name"]);
                     $value .= strval($val["value"]);
                  }

                  $variations_desc.= strval($value)." ";
               }
               $variations.= '<li class="list-group-item border-0 p-0 col-sm-12 mb-1">
                                 <input type="radio" name="variation" value="'.$variations_desc.'" onclick="detail_var('.$row->variations_id.')">
                                 <label class="col-sm-12 fs-xxs px-1">'.$variations_desc.'</label>
                              </li>';
            }
         }
      }

      if( $product!==null )
      {
         $html .= '
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <div class="modal-body">
                  <button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
                  <div class="gstore-product-quick-view bg-white rounded-3 py-6 px-4">
                     <div class="row align-items-center g-4">
                        <div class="col-xl-6 align-self-start">
                           <div class="quickview-double-slider">
                              <div class="quickview-product-slider swiper">
                                 <div class="swiper-wrapper">'.$quickview_product_slider.'</div>
                              </div>
                              <div class="product-thumbnail-slider swiper mt-80">
                                 <div class="swiper-wrapper">'.$product_thumbnail_slider.'</div>
                              </div>
                           </div>
                        </div>
                        <div class="col-xl-6">';
                           foreach ($products as $key => $row)
                           {
                              $html .= '
                              <div id="'. $row->variations_id .'" class="product-info" '. ($key > 0 ? 'hidden' : '') .'>
                                 <h4 class="mt-1 mb-3">'. $row->variations_name .'</h4>
                                 <div class="pricing mt-2">';
                                    if ( isset($row->regular_price) )
                                    {
                                       if ( isset($row->sale_price) )
                                       {
                                          $html.= '<span class="fw-bold fs-xs text-danger">'.$amount->formatCurrency(str_replace(',','.',$row->sale_price), $coin).'</span>';
                                          $html.= '<span class="fw-bold fs-xs deleted ms-1">'.$amount->formatCurrency(str_replace(',','.',$row->regular_price), $coin).'</span>';
                                       }
                                       else
                                       {
                                          $html.= '<span class="fw-bold fs-xs text-danger">'.$amount->formatCurrency(str_replace(',','.',$row->regular_price), $coin).'</span>';
                                       }
                                    }
                                    else
                                    {
                                       $html .= '<span class="fw-bold fs-xs deleted ms-1">0</span>';
                                    }
                                 $html .= '
                                 </div>
                                 <div class="widget-title d-flex mt-4">
                                    <h6 class="mb-1 flex-shrink-0">Description</h6>
                                    <span class="hr-line w-100 position-relative d-block align-self-end ms-1"></span>
                                 </div>
                                 <p class="mb-3">'.$row->short_description.'</p>
                                 <h6 class="fs-md mb-2 mt-3">'.$variations_title.':</h6>
                                 <ul class="product-radio-btn list-group list-group-horizontal mb-3 row mx-0">'.$variations.'</ul>
                              </div>';
                           }
                        $html .= '
                        </div>
                     </div>
                     <div class="row align-items-center g-4 mt-2">
                        <div class="col-xl-12 align-self-start shadow-sm">
                           <h6 class="mb-1 mt-2 flex-shrink-0">Información del producto</h6>
                           <p class="mb-3">'.$row->description.'</p>
                        </div>
                     </div>
                  </div>
                  <script>
                     function detail_var(variation_id)
                     {
                        var elements = $(".product-info");

                        elements.each(function(){
                           if( parseInt(this.id)===variation_id ){
                              $(this).removeAttr("hidden");
                              $(this).css("display", "block");
                           } else {
                              $(this).css("display", "none");
                           }
                        });
                     }
                  </script>
               </div>
            </div>
         </div>';
      }

      return $html;
   }

   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function shopGridProducts(Request $request)
    {
        $response = [];

        if ($request->precios == "0") {
            $min_price = 0;
            $max_price = 1000000;
        } else {
            $min_price = intval(explode('-', $request->precios)[0]);
            $max_price = intval(explode('-', $request->precios)[1]);
        }

        $brand = $request->brand ?? "";
        $attribute = $request->attribute ?? "";
        $criteria = trim($request->criteria);

        $query = Product::latest("products.created_at")
            ->leftJoin(DB::raw("(select
            cat1.id as cat1_id, cat1.name as cat1_name, cat1.slug as cat1_slug,
            cat2.id as cat2_id, cat2.name as cat2_name, cat2.slug as cat2_slug,
            cat3.id as cat3_id, cat3.name as cat3_name, cat3.slug as cat3_slug,
            if(cat3.id is null, cat2.id, cat3.id) as cat_id,
            if(cat3.name is null, cat2.name, cat3.name) as cat_name,
            if(cat3.slug is null, cat2.slug, cat3.slug) as cat_slug,
            if(cat3.name is null, 2, 3) as levels
         from (select id,name,slug from categories where parent_id is null) as cat1
            inner join (select id,name,slug,parent_id from categories where not parent_id is null) as cat2 on cat2.parent_id = cat1.id
            left join (select id,name,slug,parent_id from categories where not parent_id is null) as cat3 on cat3.parent_id = cat2.id)
         as categories"), "categories.cat_id", "=", DB::raw("json_extract(replace(products.categories_id,'\"',''), '$[0]')"))
            ->where(function ($sql) use ($criteria) {
                $sql->where('products.sku', 'like', '%' . $criteria . '%')
                    ->orWhere('products.name', 'like', '%' . $criteria . '%');
            })
            ->where("products.publish", 1);

        if (!empty(trim($brand))) {
            $query->where('products.brand_id', '=', $brand);
        }

        if ($request->category_id !== "*") {
            if ($request->level === "1") $query->where('categories.cat1_id', '=', $request->category_id);
            if ($request->level === "2") $query->where('categories.cat2_id', '=', $request->category_id);
            if ($request->level === "3") $query->where('categories.cat_id', '=', $request->category_id);
        }

        $products = $query->select(
            'categories.cat1_id',
            'categories.cat1_name',
            'categories.cat1_slug',
            'categories.cat2_id',
            'categories.cat2_name',
            'categories.cat2_slug',
            'categories.cat_id',
            'categories.cat_name',
            'categories.cat_slug',
            'products.categories_id',
            'products.id',
            'products.seo',
            'products.product_type',
            'products.name',
            'products.sku',
            'products.images'
        )->get();

        $skus = $products->pluck('sku')->toArray();

        // Obtener variaciones por SKU
        $all_variations = Product::select('products.sku', 'inventories.regular_price', 'inventories.sale_price', 'variations.variations')
            ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
            ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
            ->whereIn("products.sku", $skus)
            ->orderByRaw("cast(inventories.regular_price as float) asc")
            ->get()
            ->groupBy('sku');

        // Obtener productos simples por SKU
        $simple_products = Product::select('products.sku', 'inventories.regular_price', 'inventories.sale_price')
            ->leftJoin('inventories', 'inventories.sku', '=', 'products.sku')
            ->whereIn("products.sku", $skus)
            ->get()
            ->keyBy('sku');

        foreach ($products as $item) {
            $sale_price = 0;
            $regular_price = 0;

            if ($item->product_type == "variable") {
                $variaciones = $all_variations[$item->sku] ?? collect();
                $regular_prices = [];
                $sale_prices = [];
                foreach ($variaciones as $var) {

                    // if ($attribute && strpos($var->variations, $attribute) === false) continue;

                    $var_sale_price = floatval(str_replace(",", ".", $var->sale_price ?? 0));
                    $var_regular_price = floatval(str_replace(",", ".", $var->regular_price ?? 0));

                    if ($var_sale_price > 0) {
                        $sale_prices[] = $var_sale_price;
                    }
                    if ($var_regular_price > 0) {
                        $regular_prices[] = $var_regular_price;
                    }
                }

                // Obtener el precio menor (mínimo) de las variaciones
                $sale_price = !empty($sale_prices) ? min($sale_prices) : 0;
                $regular_price = !empty($regular_prices) ? min($regular_prices) : 0;
            } elseif ($item->product_type == "simple") {
                $prod_simple = $simple_products[$item->sku] ?? null;
                if ($prod_simple) {
                    $sale_price = floatval(str_replace(",", ".", $prod_simple->sale_price ?? 0));
                    $regular_price = floatval(str_replace(",", ".", $prod_simple->regular_price ?? 0));
                }
            }

            $response[] = [
                'cat1_id' => $item->cat1_id,
                'cat1_name' => $item->cat1_name,
                'cat1_slug' => $item->cat1_slug,
                'cat2_id' => $item->cat2_id,
                'cat2_name' => $item->cat2_name,
                'cat2_slug' => $item->cat2_slug,
                'cat_id' => $item->cat_id,
                'cat_name' => $item->cat_name,
                'cat_slug' => $item->cat_slug,
                'categories_id' => $item->categories_id,
                'id' => $item->id,
                'seo' => $item->seo,
                'product_type' => $item->product_type,
                'name' => $item->name,
                'sku' => $item->sku,
                'images' => $item->images,
                'sale_price' => $sale_price,
                'regular_price' => $regular_price
            ];
        }

        // Paginación si aplica
        if ($request->level === "3" || $request->level === "2") {
            $total = count($response);
            $response = json_decode(json_encode($response));
            $perPage = $request->size_page;
            $currentPage = intval($request->page ?? 1);
            $offset = ($currentPage - 1) * $perPage;
            $currentElements = array_slice($response, $offset, $perPage, true);
            $response = new LengthAwarePaginator($currentElements, $total, $perPage, $currentPage, [
                "path" => $request->url(),
                "query" => $request->query(),
            ]);
        }

        return response()->json(json_decode(json_encode($response), true));
    }


    /**
     * Display a listing of the resource.
     */
   public function shopGridProductsHtml(Request $request)
   {
      $category_id = $request->category_id;
      if ($category_id == "*") $category_id = "";

      $products = Product::latest('products.created_at')
         ->select(
            'products.id', 'products.name', 'products.sku', 'products.images', 'products.seo',
            'inventories.regular_price', 'inventories.sale_price', 'inventories.precio_de_costo',
            'additional_fields.stock_local', 'additional_fields.supplier_stock', 'additional_fields.prox_stock',
            'variations.id as variations_id', 'variations.images as variations_images',
            DB::raw('if ( isnull(cat3.id), if ( isnull(cat2.id), cat1.id, cat2.id ), cat3.id ) as cat_id'),
            DB::raw('if ( isnull(cat3.name), if ( isnull(cat2.name), cat1.name, cat2.name ), cat3.name ) as cat_name'),
            'cat1.id as cat1_id', 'cat1.name as cat1_name',
            'cat2.id as cat2_id', 'cat2.name as cat2_name',
            'cat3.id as cat3_id', 'cat3.name as cat3_name'
         )
         ->join('categories as cat1', 'cat1.id', '=', DB::raw("json_extract(replace(products.categories_id,'\"',''), '$[0]')"))
         ->join('categories as cat2', 'cat2.id', '=', 'cat1.parent_id')
         ->join('categories as cat3', 'cat3.id', '=', 'cat2.parent_id')
         ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
         ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
         ->leftJoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id')
         ->where('cat3.id', 'like', '%' . $category_id . '%')
         ->where("products.publish", 1)
         ->groupBy('products.sku')
         ->paginate(30);

      $html = "";
      foreach ($products as $row) {
         $html .= '<div class="col-lg-4 col-md-6 col-sm-10">
                  <div class="vertical-product-card rounded-2 position-relative">
                     <span class="offer-badge text-white fw-bold fs-xxs bg-danger position-absolute start-0 top-0">-12% OFF</span>
                     <div class="thumbnail position-relative text-center p-4">
                           <a href="product-details.html">
                              <img src="' . $this->crmUrl . (str_contains($row['images'], ',') ? explode(',', $row['images'])[0] : $row['images']) . '" alt="' . $row['sku'] . '" class="img-fluid" style="width:278px; height:206px;">
                           </a>
                           <div class="product-btns position-absolute d-flex gap-2 flex-column">
                              <a href="javascript:void(0)" class="rounded-btn"><i class="fa-regular fa-heart"></i></a>
                              <a href="javascript:void(0)" class="rounded-btn">
                                 <svg width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path fill-rule="evenodd" clip-rule="evenodd" d="M10.705 0.201222C10.4317 0.469526 10.4317 0.904522 10.705 1.17283L11.6101 2.06107H7.70001C6.15364 2.06107 4.90001 3.29144 4.90001 4.80917V5.49619C4.90001 5.87564 5.21341 6.18322 5.60001 6.18322C5.98662 6.18322 6.30001 5.87564 6.30001 5.49619V4.80917C6.30001 4.0503 6.92679 3.43512 7.70001 3.43512H11.6101L10.705 4.32337C10.4317 4.59166 10.4317 5.02668 10.705 5.29496C10.9784 5.56325 11.4216 5.56325 11.695 5.29496L13.795 3.2339C14.0683 2.96559 14.0683 2.5306 13.795 2.26229L11.695 0.201222C11.4216 -0.0670741 10.9784 -0.0670741 10.705 0.201222ZM8.40001 4.80917C8.0134 4.80917 7.70001 5.11675 7.70001 5.49619V6.18322C7.70001 6.9421 7.07323 7.55726 6.30001 7.55726H2.38995L3.29498 6.66901C3.56835 6.40073 3.56835 5.9657 3.29498 5.69742C3.02161 5.42914 2.5784 5.42914 2.30503 5.69742L0.205023 7.75849C-0.0683411 8.02678 -0.0683411 8.4618 0.205023 8.73008L2.30503 10.7912C2.5784 11.0594 3.02161 11.0594 3.29498 10.7912C3.56835 10.5229 3.56835 10.0878 3.29498 9.81957L2.38995 8.93131H6.30001C7.84638 8.93131 9.10001 7.70092 9.10001 6.18322V5.49619C9.10001 5.11675 8.78662 4.80917 8.40001 4.80917Z" fill="#AEB1B9" />
                                 </svg>
                              </a>
                              <a onclick="quickview_js(\'' . $this->baseUrl . '\',' . $row['id'] . ',' . $row['variations_id'] . ')" data-bs-toggle="modal" class="rounded-btn">
                                 <i class="fa-regular fa-eye"></i>
                              </a>
                           </div>
                     </div>
                     <div class="card-content">
                           <a href="shop-grid.html" class="mb-2 d-inline-block text-secondary fw-semibold fs-xxs">' . $row['sku'] . '</a>
                           <a href="javascript:void(0)" class="card-title fw-bold d-block mb-2">' . $row['name'] . '</a>
                           <div class="d-flex align-items-center flex-nowrap star-rating fs-xxs mb-2">
                              <ul class="d-flex align-items-center me-2">
                                 <li class="text-warning"><i class="fa-solid fa-star"></i></li>
                                 <li class="text-warning"><i class="fa-solid fa-star"></i></li>
                                 <li class="text-warning"><i class="fa-solid fa-star"></i></li>
                                 <li class="text-warning"><i class="fa-solid fa-star"></i></li>
                                 <li class="text-warning"><i class="fa-solid fa-star"></i></li>
                              </ul>
                              <span class="flex-shrink-0">(5.2k {!! __("Reviews") !!})</span>
                           </div>
                           <h6 class="price text-danger mb-3">' . (is_null($row["sale_price"]) ? 0 : $row["regular_price"]) . '</h6>
                           <div class="card-progressbar mb-2 rounded-pill">
                              <span class="card-progress bg-primary" data-progress="60%"></span>
                           </div>
                           <p class="mb-0 fw-semibold">{!! __("available") !!}: <span class="fw-bold text-secondary">' . (is_null($row["stock_local"]) ? 0 : $row["stock_local"]) . '/' . (is_null($row["stock_proveedor"]) ? 0 : $row["stock_proveedor"]) . '</span></p>
                     </div>
                     <div class="card-btn bg-white">
                           <a href="/cart/' . $row['id'] . '/' . $row['variations_id'] . '" class="btn btn-secondary d-block btn-md rounded-1">{!! __("Add to Cart") !!}</a>
                     </div>
                  </div>
               </div>';
      }

      return $html;
   }

   /**
      * Display product best selling
      * Developed by Engineer López Richard in March 13, 2024
      *
      * @return \Illuminate\Http\Response
      */
   public function getBestSelling(Request $request)
   {
      $productController = new ProductController();
      $max = $productController->getMax();
      if($max > 0) $offset = random_int(1, $max-10);

      $products = Product::latest('products.created_at')
         ->select(
            'products.id', 'products.name', 'products.sku',
            'products.seo', 'products.images', 'products.product_type',
            'inventories.regular_price', 'inventories.sale_price',
            'inv.regular_price as inv_regular_price', 'inv.sale_price as inv_sale_price')
         ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
         ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
         ->leftJoin('inventories as inv', 'inv.sku', '=', 'products.sku')
         ->where("products.publish", 1)
         ->offset($offset)
         ->limit($request->limit)
         ->cursor()
         ->remember(600);

      return response()->json($products);
   }

   /**
      * Display a listing of the resource.
      *
      */
   public function getWeeklyBestDeals($offset = 1, $limit = 4)
   {
      $products = Product::latest('products.created_at')
         ->select(
            'products.id',
            'products.name',
            'products.seo',
            'products.short_description',
            'products.sku',
            'products.product_type',
            'products.images',
            'inventories.regular_price',
            'inventories.sale_price',
            'inv.regular_price as inv_regular_price',
            'inv.sale_price as inv_sale_price'
         )
         ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
         ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
         ->leftJoin('inventories as inv', 'inv.sku', '=', 'products.sku')
         ->where("products.publish", 1)
         ->offset($offset)
         ->limit($limit)
         ->cursor()
         ->remember(600);

      return json_encode($products);
   }

      /**
         * Display a listing of the resource.
         *
         */
      public function getNewProducts($offset = 1, $limit = 6)
      {
         $products = Product::latest('products.created_at')
            ->select('products.id', 'products.name', 'products.seo', 'products.short_description',
                     'products.sku', 'products.product_type', 'products.images',
                     'inventories.regular_price', 'inventories.sale_price',
                     'inv.regular_price as inv_regular_price', 'inv.sale_price as inv_sale_price')
            ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
            ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
            ->leftJoin('inventories as inv', 'inv.sku', '=', 'products.sku')
            ->where("products.publish", 1)
            ->orderBy("products.created_at", "desc")
            ->offset($offset)
            ->limit($limit)
            ->get();

         return json_encode($products);
      }

      /**
       * Display a listing of the resource.
      *
      */
      public function getBrowserRecentPost($offset = 1, $limit = 3)
      {
         $products = Product::latest('products.created_at')
            ->select('products.id', 'products.name', 'products.seo', 'products.short_description',
                     'products.sku', 'products.product_type', 'products.images',
                     'inventories.regular_price', 'inventories.sale_price',
                     'inv.regular_price as inv_regular_price', 'inv.sale_price as inv_sale_price')
            ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
            ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
            ->leftJoin('inventories as inv', 'inv.sku', '=', 'products.sku')
            ->where("products.publish", 1)
            ->offset($offset)
            ->limit($limit)
            ->cursor()
            ->remember(600);

         return json_encode($products);
      }

   /**
      * Display a listing of the resource.
      *
      * @return \Illuminate\Http\Response
      */
   public function getProducts(Request $request)
   {
      $products = [];
      $category_id = $request->category_id;
      if ($category_id == "*") $category_id = "";

      $products = Product::latest('products.created_at')
         ->select(
            'products.id',
            'products.name',
            'products.images',
            'products.sku',
            'products.seo',
            'inventories.regular_price',
            'inventories.sale_price',
            'inventories.precio_de_costo',
            'additional_fields.stock_local',
            'additional_fields.supplier_stock',
            'variations.id as variations_id',
            DB::raw('if ( isnull(cat3.id), if ( isnull(cat2.id), categories.id, cat2.id ), cat3.id ) as cat_id'),
            DB::raw('if ( isnull(cat3.name), if ( isnull(cat2.name), categories.name, cat2.name ), cat3.name ) as cat_name'),
            'additional_fields.prox_stock'
         )
         ->join('inventories', 'inventories.parent_sku', '=', 'products.sku')
         ->leftJoin('variations', 'variations.sku', '=', 'inventories.sku')
         ->join('additional_fields', 'additional_fields.id', '=', 'products.additional_id')
         ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
         ->join('brands', 'brands.id', '=', 'products.brand_id')
         ->join('categories', DB::raw("json_extract(replace(products.categories_id,'\"',''), '$[0]')"), '=', 'categories.id')
         ->leftJoin('categories as cat2', 'cat2.id', '=', 'categories.parent_id')
         ->leftJoin('categories as cat3', 'cat3.id', '=', 'cat2.parent_id')
         ->where('cat3.id', 'like', '%' . $category_id . '%')
         ->where("products.publish", 1)
         ->groupBy('products.sku')
         ->paginate(2);

      return response()->json($products);
   }

   public function getProductSKU($sku)
   {
      $product = Product::where('sku', $sku)->first();
      return response()->json($product);
   }

   /**
      * Display a listing of the resource.
      *
      */
   public function listProductOrderHtml(Request $request)
   {
      $products = [];
      $category_id = $request->category_id;
      if ($category_id == "*") $category_id = "";

      $products = DB::table('products')
         ->latest('products.created_at')
         ->select(
         'products.id',
         'products.name',
         'products.images',
         'products.sku',
         'inventories.regular_price',
         'inventories.sale_price',
         'inventories.precio_de_costo',
         'additional_fields.stock_local',
         'additional_fields.supplier_stock',
         'variations.id as variations_id',
         'cat1.id as cat1_id',
         'cat1.name as cat1_name',
         'cat2.id as cat2_id',
         'cat2.name as cat2_name',
         'cat3.id as cat3_id',
         'cat3.name as cat3_name',
         DB::raw('if ( isnull(cat3.id), if ( isnull(cat2.id), cat1.id, cat2.id ), cat3.id ) as cat_id'),
         DB::raw('if ( isnull(cat3.name), if ( isnull(cat2.name), cat1.name, cat2.name ), cat3.name ) as cat_name'),
         'additional_fields.prox_stock'
         )
         ->join('inventories', 'inventories.parent_sku', '=', 'products.sku')
         ->leftJoin('variations', 'variations.sku', '=', 'inventories.sku')
         ->join('additional_fields', 'additional_fields.id', '=', 'products.additional_id')
         ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
         ->join('brands', 'brands.id', '=', 'products.brand_id')
         ->join('categories as cat1', DB::raw("json_extract(replace(products.categories_id,'\"',''), '$[0]')"), '=', 'cat1.id')
         ->leftJoin('categories as cat2', 'cat2.id', '=', 'cat1.parent_id')
         ->leftJoin('categories as cat3', 'cat3.id', '=', 'cat2.parent_id')
         ->where('cat3.id', '=', $category_id)
         ->groupBy('products.sku')
         ->cursor()
         ->remember(600);

      $html = '';
      foreach ($products as $key => $row) {
         $html .= '<tr class="mb-1">';
         $html .= '<td>';
         $html .= '<div class="row">';
         $html .= '<div class="col-3"><a href="javascript:void" onclick="list_variations_product_order_html(\'' . $row->sku . '\', ' . $row->variations_id . ')">';
         $html .= '<img src="' . explode(',', $row->images)[0] . '" alt="' . $row->sku . '" class="img-thumbnail">';
         $html .= '</a></div>';
         $html .= '<div class="col-9 pl-0">';
         $html .= '<div class="row">';
         $html .= '<div class="prod_sku col-12">' . $row->sku . '</div>';
         $html .= '<div class="prod_name col-12">' . $row->name . '</div>';
         $html .= '</div>';
         $html .= '</div>';
         $html .= '</div>';
         $html .= '</td>';
         $html .= '</tr>';
      }

      return $html;
   }

   /**
      * Display a listing of the resource.
      *
      */
   public function listVariationsProductOrderHtml(Request $request)
   {
      $variations = [];
      $variations = DB::table('variations')
         ->latest('variations.created_at')
         ->select(
         'variations.id as variations_id',
         'variations.sku',
         'variations.name',
         'variations.images',
         'variations.weight',
         'inventories.regular_price',
         'inventories.sale_price',
         'additional_fields.stock_local',
         'additional_fields.supplier_stock'
         )
         ->leftJoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id')
         ->leftJoin('inventories', 'inventories.parent_sku', '=', 'variations.parent_sku')
         ->where('variations.parent_sku', '=', $request->parent_sku)
         ->cursor()
         ->remember(600);

      $html = '';
      foreach ($variations as $key => $row) {
         $stock = $row->stock_local === null ? 0 : $row->stock_local;
         $price = $row->regular_price === null ? $row->sale_price : $row->regular_price;
         $html .= '<tr class="mb-1">';
         $html .= '<td>';
         $html .= '<div class="row">';
         $html .= '<div class="col-3">';
         $html .= '<a href="javascript:void" onclick="marcar()">';
         $html .= '<img id="var_images" src="' . explode(',', $row->images)[0] . '" alt="' . $row->sku . '" class="img-thumbnail">';
         $html .= '</a>';
         $html .= '</div>';
         $html .= '<div class="col-9 pl-0">';
         $html .= '<div class="row"><input type="hidden" class="variations_id" value="' . $row->variations_id . '">';
         $html .= '<div class="var_sku col-12 text-bold">' . $row->sku . '</div>';
         $html .= '<div class="var_name col-12">' . $row->name . '</div>';
         $html .= '<div class="col-12">Stock: <span class="var_stock">' . $stock . '</span></div>';
         $html .= '<div class="col-12">Precio: <span class="var_price text-bold">' . $price . '</span>€</div>';
         $html .= '</div>';
         $html .= '</div>';
         $html .= '</div>';
         $html .= '</td>';
         $html .= '</tr>';
      }

      return $html;
   }

   /**
      * Display a listing exportacion basic products.
      *
      * @return \Illuminate\Http\Response
      */
   public function getExportacionBasicProducts(Request $request)
   {
      $response = [];

      $products = Product::latest()
         ->select("products.id", "products.product_type")
         ->get();

      foreach($products as $product)
      {
         /***************************************************** */
         $pquery = Product::latest("products.created_at")
            ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->where('products.id', $product->id);

         if($product->product_type === "variable") {
            $pquery->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku');
            $pquery->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id');
            $pquery->leftJoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id');
         }
         if($product->product_type === "simple") {
            $pquery->leftJoin('inventories', 'inventories.sku', '=', 'products.sku');
            $pquery->leftJoin('additional_fields', 'additional_fields.id', '=', 'products.additional_id');
         }
         $products_query = $pquery->select(
            "products.id",
            "products.product_type",
            "products.sku",
            "products.seo",
            "products.name",
            "products.tax_class",
            "products.weight",
            "products.publish",
            "products.shipping_class",
            "brands.name as brands_name",
            "suppliers.name as suppliers_name",

            'inventories.regular_price',
            'inventories.sale_price',
            'inventories.precio_de_costo',

            'inventories.precio_de_costo_oferta',
            'inventories.gastos_de_gestion',
            'inventories.precio_de_transporte',

            'inventories._francia_regular_price',
            'inventories._francia_sale_price',
            'inventories._portugal_regular_price',
            'inventories._portugal_sale_price',
            'inventories._belgica_regular_price',
            'inventories._belgica_sale_price',
            'inventories._dinamarca_regular_price',
            'inventories._dinamarca_sale_price',
            'inventories._irlanda_regular_price',
            'inventories._irlanda_sale_price',

            'additional_fields.reference as additional_reference',
            'additional_fields.barcode as additional_barcode',
            'additional_fields.stock_local',
            'additional_fields.supplier_stock',
            'additional_fields.cash_on_delivery',
            'products.short_description',
            'products.description',
            'products.images',
         );
         if($product->product_type === "variable") {
            $products_query->addSelect(
               'variations.sku as variations_sku', 'variations.id as variations_id',
               'variations.name as variations_name', 'variations.attributes as variations_attr',
               'variations.variations as variations_variat', 'variations.images as variations_images'
            );
         }

         $productsq = $products_query->first();

         $cash_on_delivery = "";
         if(isset($productsq->cash_on_delivery)) {
            switch ($productsq->cash_on_delivery) {
               case 1: $cash_on_delivery = "Gestión por defecto de la empresa"; break;
               case 2: $cash_on_delivery = "No usar gestión de stock"; break;
               case 3: $cash_on_delivery = "No vender si no hay stock (Propio o del proveedor)"; break;
               case 4: $cash_on_delivery = "No vender si no hay stock (Propio)"; break;
               case 5: $cash_on_delivery = "El pedido se puede atrasar"; break;
            }
         }

         if($product->product_type==="variable") {
            $reference = "";
         } else {
            $reference = isset($productsq->additional_reference) ? $productsq->additional_reference : "";
         }

         $attributes = [];
         if($product->product_type==="variable") {
            $attr = [];
            $attr = json_decode($productsq->variations_variat, true);
            if (is_array($attr)) {
               if (count($attr) > 0) $attributes =  $attr[0]['variation'];
            } else {
               $attributes = [];
            }
         }

         if($product->product_type === "simple") {
            array_push($response, [
               "tipo" => $product->product_type,
               "reference" => $reference,
               "parent_sku" => "",
               "sku" => isset($productsq->sku) ? $productsq->sku : "",
               "seo" => isset($productsq->seo) ? $productsq->seo : "",
               "name" => isset($productsq->name) ? $productsq->name : "",

               "precio_de_costo" => isset($productsq->precio_de_costo) ? $productsq->precio_de_costo : "",
               "regular_price" => isset($productsq->regular_price) ? $productsq->regular_price : "", // Precio de venta
               "sale_price" => isset($productsq->sale_price) ? $productsq->sale_price : "", // Precio de oferta

               "Precio costo oferta" => isset($productsq->precio_de_costo_oferta) ? $productsq->precio_de_costo_oferta : "",
               "Gastos de gestion" => isset($productsq->gastos_de_gestion) ? $productsq->gastos_de_gestion : "",
               "Precio de transporte" => isset($productsq->precio_de_transporte) ? $productsq->precio_de_transporte : "",

               "Precio venta Francia" => isset($productsq->_francia_regular_price) ? $productsq->_francia_regular_price : "",
               "Precio oferta Francia" => isset($productsq->_francia_sale_price) ? $productsq->_francia_sale_price : "",
               "Precio venta Portugal" => isset($productsq->_portugal_regular_price) ? $productsq->_portugal_regular_price : "",
               "Precio oferta Portugal" => isset($productsq->_portugal_sale_price) ? $productsq->_portugal_sale_price : "",
               "Precio venta Belgica" => isset($productsq->_belgica_regular_price) ? $productsq->_belgica_regular_price : "",
               "Precio oferta Belgica" => isset($productsq->_belgica_sale_price) ? $productsq->_belgica_sale_price : "",
               "Precio venta Dinamarca" => isset($productsq->_dinamarca_regular_price) ? $productsq->_dinamarca_regular_price : "",
               "Precio oferta Dinamarca" => isset($productsq->_dinamarca_sale_price) ? $productsq->_dinamarca_sale_price : "",
               "Precio venta Irlanda" => isset($productsq->_irlanda_regular_price) ? $productsq->_irlanda_regular_price : "",
               "Precio oferta Irlanda" => isset($productsq->_irlanda_sale_price) ? $productsq->_irlanda_sale_price : "",

               "stock_local" => isset($productsq->stock_local) ? $productsq->stock_local : "",
               "supplier_stock" => isset($productsq->supplier_stock) ? $productsq->supplier_stock : "",
               "tax_class" => isset($productsq->tax_class) ? $productsq->tax_class : "",
               "weight" => isset($productsq->weight) ? $productsq->weight : "",
               "publish" => isset($productsq->publish) ? $productsq->publish : 0,
               "brands" => isset($productsq->brands_name) ? $productsq->brands_name : "",
               "suppliers" => isset($productsq->suppliers_name) ? $productsq->suppliers_name : "",
               "barcode" => isset($productsq->additional_barcode) ? $productsq->additional_barcode : "",
               "cash_on_delivery" => $cash_on_delivery,
               "shipping_class" => isset($productsq->shipping_class) ? $productsq->shipping_class : "",
               "short_description" => isset($productsq->short_description) ? $productsq->short_description : "",
               "description" => isset($productsq->description) ? $productsq->description : "",
               "images" => isset($productsq->images) ? $productsq->images : "",
            ]);
         }

         if($product->product_type === "variable") {
            array_push($response, [
               "tipo" => $product->product_type,
               "reference" => $reference,
               "parent_sku" => "",
               "sku" => isset($productsq->sku) ? $productsq->sku : "",
               "seo" => isset($productsq->seo) ? $productsq->seo : "",
               "name" => isset($productsq->name) ? $productsq->name : "",

               "precio_de_costo" => "",
               "regular_price" => "",
               "sale_price" => "",

               "Precio costo oferta" => "",
               "Gastos de gestion" => "",
               "Precio de transporte" => "",

               "Precio venta Francia" => "",
               "Precio oferta Francia" => "",
               "Precio venta Portugal" => "",
               "Precio oferta Portugal" => "",
               "Precio venta Belgica" => "",
               "Precio oferta Belgica" => "",
               "Precio venta Dinamarca" => "",
               "Precio oferta Dinamarca" => "",
               "Precio venta Irlanda" => "",
               "Precio oferta Irlanda" => "",

               "stock_local" => "",
               "supplier_stock" => "",
               "tax_class" => "",
               "weight" => isset($productsq->weight) ? $productsq->weight : "",
               "publish" => isset($productsq->publish) ? $productsq->publish : 0,
               "brands" => isset($productsq->brands_name) ? $productsq->brands_name : "",
               "suppliers" => isset($productsq->suppliers_name) ? $productsq->suppliers_name : "",
               "barcode" => "",
               "cash_on_delivery" => $cash_on_delivery,
               "shipping_class" => isset($productsq->shipping_class) ? $productsq->shipping_class : "",
               "short_description" => isset($productsq->short_description) ? $productsq->short_description : "",
               "description" => isset($productsq->description) ? $productsq->description : "",
               "images" => isset($productsq->images) ? $productsq->images : "",
            ]);

            $items = "";
            foreach ($attributes as $attr) {
               $response[count($response)-1]["{$attr['name']}"] = isset($attr['value']) ? $attr['value']:"";
               if (count($attributes) == 1) {
                  $items = "{$attr['name']}";
               } else {
                  $items = "{$items},{$attr['name']}";
               }
            }
            $response[count($response)-1]["Variacion"] = $items;
         }

         /***************************************************** */
         if($product->product_type === "variable") {
            $query = Product::latest("products.created_at")
               ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
               ->join('brands', 'brands.id', '=', 'products.brand_id')
               ->where('products.id', $product->id);

            $query->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku');
            $query->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id');
            $query->leftJoin('additional_fields', 'additional_fields.id', '=', 'variations.additional_id');

            $variations_query = $query->select(
               "brands.name as brands_name",
               "suppliers.name as suppliers_name",
               'inventories.regular_price',
               'inventories.sale_price', 'inventories.precio_de_costo',
               'additional_fields.reference as additional_reference',
               'additional_fields.barcode as additional_barcode',
               'additional_fields.stock_local',
               'additional_fields.supplier_stock',
               'additional_fields.cash_on_delivery',
               "products.shipping_class",
            );
            $variations_query->addSelect(
               'variations.short_description',
               'variations.description',
               'variations.images',
               'variations.tax_class', 'variations.weight',
               'variations.publish', 'variations.parent_sku',
               'variations.sku as variations_sku', 'variations.id as variations_id',
               'variations.name as variations_name', 'variations.attributes as variations_attr',
               'variations.variations as variations_variat', 'variations.images as variations_images'
            );

            $variations = $variations_query->get();

            foreach($variations as $variation) {

               $cash_on_delivery = "";
               if(isset($productsq->cash_on_delivery)) {
                  switch ($variation->cash_on_delivery) {
                     case 1: $cash_on_delivery = "Gestión por defecto de la empresa"; break;
                     case 2: $cash_on_delivery = "No usar gestión de stock"; break;
                     case 3: $cash_on_delivery = "No vender si no hay stock (Propio o del proveedor)"; break;
                     case 4: $cash_on_delivery = "No vender si no hay stock (Propio)"; break;
                     case 5: $cash_on_delivery = "El pedido se puede atrasar"; break;
                  }
               }

               array_push($response, [
                  "tipo" => "variation",
                  "reference" => isset($productsq->additional_reference) ? $variation->additional_reference : "",
                  "parent_sku" => $variation->parent_sku,
                  "sku" => isset($variation->variations_sku) ? $variation->variations_sku : "",
                  "name" => isset($variation->variations_name) ? $variation->variations_name : "",

                  "precio_de_costo" => isset($variation->precio_de_costo) ? $variation->precio_de_costo : "",
                  "regular_price" => isset($variation->regular_price) ? $variation->regular_price : "",
                  "sale_price" => isset($variation->sale_price) ? $variation->sale_price : "",

                  "Precio costo oferta" => isset($productsq->precio_de_costo_oferta) ? $productsq->precio_de_costo_oferta : "",
                  "Gastos de gestion" => isset($productsq->gastos_de_gestion) ? $productsq->gastos_de_gestion : "",
                  "Precio de transporte" => isset($productsq->precio_de_transporte) ? $productsq->precio_de_transporte : "",

                  "Precio venta Francia" => isset($productsq->_francia_regular_price) ? $productsq->_francia_regular_price : "",
                  "Precio oferta Francia" => isset($productsq->_francia_sale_price) ? $productsq->_francia_sale_price : "",
                  "Precio venta Portugal" => isset($productsq->_portugal_regular_price) ? $productsq->_portugal_regular_price : "",
                  "Precio oferta Portugal" => isset($productsq->_portugal_sale_price) ? $productsq->_portugal_sale_price : "",
                  "Precio venta Belgica" => isset($productsq->_belgica_regular_price) ? $productsq->_belgica_regular_price : "",
                  "Precio oferta Belgica" => isset($productsq->_belgica_sale_price) ? $productsq->_belgica_sale_price : "",
                  "Precio venta Dinamarca" => isset($productsq->_dinamarca_regular_price) ? $productsq->_dinamarca_regular_price : "",
                  "Precio oferta Dinamarca" => isset($productsq->_dinamarca_sale_price) ? $productsq->_dinamarca_sale_price : "",
                  "Precio venta Irlanda" => isset($productsq->_irlanda_regular_price) ? $productsq->_irlanda_regular_price : "",
                  "Precio oferta Irlanda" => isset($productsq->_irlanda_sale_price) ? $productsq->_irlanda_sale_price : "",

                  "stock_local" => isset($variation->stock_local) ? $variation->stock_local : "",
                  "supplier_stock" => isset($variation->supplier_stock) ? $variation->supplier_stock : "",
                  "tax_class" => isset($variation->tax_class) ? $variation->tax_class : "",
                  "weight" => isset($variation->weight) ? $variation->weight : "",
                  "publish" => isset($variation->publish) ? $variation->publish : "",
                  "brands" => isset($variation->brands_name) ? $variation->brands_name : "",
                  "suppliers" => isset($variation->suppliers_name) ? $variation->suppliers_name : "",
                  "barcode" => isset($variation->additional_barcode) ? $variation->additional_barcode : "",
                  "cash_on_delivery" => $cash_on_delivery,
                  "shipping_class" => isset($variation->shipping_class) ? $variation->shipping_class : "",
                  "short_description" => isset($variation->short_description) ? $variation->short_description : "",
                  "description" => isset($variation->description) ? $variation->description : "",
                  "images" => isset($variation->images) ? $variation->images : "",
               ]);
            }
         }

      }

      return response()->json($response);
   }

   /**
    * Exists SKU products in data base.
    *
    */
   public function exists_SKU($sku) : bool {
      $response = false;

      $product = Product::where("sku", $sku)->first();
      if(isset($product)) $response = true;

      return $response;
   }

   /**
    * Process seo.
    *
    * @return \Illuminate\Http\Response
    */
   public function processSeo(Request $request) {
      $key_words = explode(" ", $request->name);

      $url = "";
      foreach($key_words as $key => $key_word) {
         if(strlen($key_word) > 3) {
            if($key > 0) $url .= "-{$key_word}";
            if($key == 0) $url .= "{$key_word}";
         }
      }
      $url .= "_{$request->sku}";

      return response()->json([
         "data" => [
            "sku" => $request->sku,
            "name" => $request->name,
            "url" => $url
         ]
      ]);
   }

   /**
    * Process seo all.
    *
    * @return \Illuminate\Http\Response
    */
    public function processAllSeo(Request $request) {
      $products = Product::latest()
         ->select("id", "sku", "name", "seo")
         ->get();

      foreach($products as $product) {
         $key_words = explode(" ", $product->name);

         $url = "";
         foreach($key_words as $key => $key_word) {
            if(strlen($key_word) > 3) {
               if($key > 0) $url .= "-{$key_word}";
               if($key == 0) $url .= "{$key_word}";
            }
         }

         $url .= "_{$product->sku}";

         Product::where("id", $product->id)->update([
               "seo" => $url,
            ]);
      }

      $products = Product::latest()
         ->select("id", "sku", "name", "seo")
         ->get();

      return response()->json($products);
   }

   /**
    * Exists the products
    */
   public function exist_product(Request $request) : bool
   {
      $product = Product::where('sku', $request->sku)->first();
      return isset($product);
   }

   /**
    * Data to validate product.
    */
   public function data_to_validate_product(Request $request)
   {
      $query = $product = Product::latest("products.created_at")
         ->where('products.id', $request->product_id);

      if (isset($request->variations_id)) {
         $query->join("variations", "variations.parent_sku", "=", "products.sku");
         $query->join("additional_fields", "additional_fields.id", "=", "variations.additional_id");
         $query->where("variations.id", "=", $request->variations_id);
      } else {
         $query->join("additional_fields", "additional_fields.id", "=", "products.additional_id");
      }

      $product = $query->select(
         "products.id",
         "products.sku",
         "products.name",
         "additional_fields.min_amount",
      );

      if (isset($request->variations_id)) {
         $product->addSelect("variations.id as variations_id");
      }

      return response()->json($product->first());
   }

   /**
    * Get management cost.
    */
   public function getManagementCost(Request $request)
   {
      $management_cost = 0;
      $response = [ "management_cost" => $management_cost, ];
      $products = json_decode($request->products);

      foreach ($products as $item) {
         $query = $product = Product::latest("products.created_at")
            ->where('products.id', $item->id);

         if (isset($item->variations_id)) {
            $query->join("variations", "variations.parent_sku", "=", "products.sku");
            $query->join("inventories", "inventories.id", "=", "variations.inventory_id");
            $query->where("variations.id", "=", $item->variations_id);
         } else {
            $query->join("inventories", "inventories.sku", "=", "products.sku");
         }

         $product = $query->select("inventories.gastos_de_gestion");
         $product = json_decode($product->first());

         if (isset($product)) $management_cost += (isset($product->gastos_de_gestion) ?$product->gastos_de_gestion:0);
         $response["management_cost"] = $management_cost;
      }

      return response()->json($response);
   }

   /**
    * Update position variation.
    */
   public function updateVariationsPositions(){
      $products = json_decode(Product::where('product_type', 'variable')
         ->select('id', 'sku', 'name')
         ->orderBy('id', 'asc')
         ->get());

      foreach ($products as $item) {
         $variations = Variation::where('parent_sku', $item->sku)
            ->orderBy('parent_sku', 'asc')
            ->orderBy('position', 'asc')
            ->orderBy('sku', 'asc')
            ->get();

         foreach ($variations as $key => $vari) {
            $vari->update(['position' => $key+1]);
         }
      }

      return response()->json([
         'Completado'
      ]);
   }

}
