<?php

namespace App\Http\Controllers;

use App\Models\FormImport;
use App\Models\FormColumn;
use App\Models\User;
use App\Models\ProductImport;
use App\Models\Supplier;
use App\Models\Product;

use App\Imports\ProductsImport;
use App\Models\AdditionalField;
use App\Models\Brand;
use App\Models\Categories;
use App\Models\Inventory;
use App\Models\Variation;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;

use Exception;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductImportController extends Controller
{

   public function index(Request $request)
   {
      $productImports = ProductImport::latest("product_imports.created_at")
         ->select(
            "product_imports.id", "product_imports.user_id", "product_imports.created_at",
            "product_imports.status", "product_imports.percentage", "product_imports.log",
            "users.name as user_name", "users.email as user_email"
         )
         ->join("users", "users.id", "=", "product_imports.user_id")
         ->get();

      return view('importsProduct', [
         'productImports' => $productImports,
         'fileImport' => null,
         'headings' => null,
         'users' => null,
         'columns' => []
      ]);
   }

   public function json(Request $request)
   {
      $productImports = ProductImport::latest("product_imports.created_at")
         ->select(
            "product_imports.id", "product_imports.user_id", "product_imports.created_at",
            "product_imports.status", "product_imports.percentage", "product_imports.log",
            "users.name as user_name", "users.email as user_email"
         )
         ->join("users", "users.id", "=", "product_imports.user_id")
         ->orderBy("product_imports.id", "asc")
         ->get();

      $data = [ 
         "data" => json_decode($productImports, true) 
      ];

      return response()->json($data);
   }

   public function import(Request $request)
   {
      $pathTmp = $request->file('fileImport')->store('temp');
      $path = storage_path('app') . '/' . $pathTmp;
      Excel::import(new ProductsImport, $path);

      return redirect('/imports/products');
   }

   public function importsProduct()
   {
      return view('importsProduct', [
         'fileImport' => null,
         'headings' => null,
         'users' => null,
         'columns' => []
      ]);
   }

   public function formImport(Request $request)
   {
      HeadingRowFormatter::default('none');
      $headings = (new HeadingRowImport)->toCollection($request->file('book')[0]);
      FormImport::query()->delete();
      foreach ($headings as $heading) {
      }
      $totalColumn = count($heading[0]);
      for ($a = 0; $totalColumn !== $a; $a++) {
         $value = $heading[0][$a];
         $head_excel = new FormImport();
         $head_excel->head_excel = $value;
         $head_excel->save();
      }

      $fileImport = $request->file('fileImport');
      $headings = FormImport::all();
      $users = User::all();
      $columns = FormColumn::orderBy('sort', 'asc')->get();

      $html = "";
      foreach ($columns as $column) {
         $cols = json_decode($column->meta);
         if ($column->is_attribute == 'true') {
         foreach ($headings as $heading) {
            if (in_array("$heading->head_excel", $cols)) {
               $html .= '<div class="py-1 sm:flex sm:py-3 sm:px-6">';
               $html .= '<dt class="w-2/5 items-center flex text-sm font-medium text-gray-500">' . $column->name . '</dt>';
               $html .= '<dd class="w-3/5 mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">';
               $html .= '<input type="hidden" value="' . $column->slug . '" name="attributes[]">';
               $html .= '<select class="is_attribute w-full h-9 border pl-6 mr-3 block rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" name="' . $column->slug . '">';
               $html .= '<option value="">Choose Option...</option>';
               foreach ($headings as $heading) {
               if (in_array("$heading->head_excel", $cols)) {
                  $html .= '<option selected value="' . $heading->head_excel . '">' . $heading->head_excel . '</option>';
               } else {
                  $html .= '<option value="' . $heading->head_excel . '">' . $heading->head_excel . '</option>';
               }
               }
               $html .= '</select>';
               $html .= '</dd>';
               $html .= '</div>';
            }
         }
         } else {
         foreach ($headings as $heading) {
            if (in_array("{$heading->head_excel}", $cols)) {
               $html .= '<div class="py-1 sm:flex sm:py-3 sm:px-6">';
               $html .= '<dt class="w-2/5 items-center flex text-sm font-medium text-gray-500">' . $column->name . '</dt>';
               $html .= '<dd class="w-3/5 mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">';
               $html .= '<select class="w-full h-9 border pl-6 mr-3 block rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" name="' . $column->slug . '">';
               $html .= '<option value="">Choose Option...</option>';
               foreach ($headings as $heading) {
                  if (in_array("{$heading->head_excel}", $cols)) {
                     $html .= '<option selected value="' . $heading->head_excel . '">' . $heading->head_excel . '</option>';
                  } else {
                     $html .= '<option value="' . $heading->head_excel . '">' . $heading->head_excel . '</option>';
                  }
               }
               $html .= '</select>';
               $html .= '</dd>';
               $html .= '</div>';
            }
         }
         }
      }

      echo ($html);
   }

   public function test_import(Request $request)
   {
      $respose = null;

      if( isset($request->supplier) ){
         if( $request->supplier ){
            $response = Supplier::updateOrCreate(
               [
                  'name'    => $request->supplier
               ],
               [
                  'name'    => $request->supplier,
                  'slug'    => Str::slug($request->supplier),
                  'publish' => 1,
               ]
            );
         }
      }

      return $response;
   }

   public function report(Request $request)
   {
      $return = [];
      $irow = 2;
      $row = null;

      $productImports = ProductImport::where("product_imports.id", $request->import_id)->first();
      $rs = json_decode($productImports->log);

      foreach($rs as $item)
      {
         try 
         {
            if (is_null($item->product))
            {
               $product = Product::where("sku", $item->sku)->select("name")->first();
            } 
            else 
            {
               $product = Product::where("id", $item->product)->select("name")->first();
            }

            if (isset($item->row)) $row = $item->row; else $row = $irow;
            
            array_push($return, [
               "row" => $row,
               "sku" => $item->sku,
               "product" => $product->name,
               "tag" => $item->tag,
               "categories" => Categories::where("id", $item->categories)->select("name")->first(),
               "supplier" => Supplier::where("id", $item->supplier)->select("name")->first(),
               "brand" => Brand::where("id", $item->brand)->select("name")->first(),
               "additionalField" => AdditionalField::where("id", $item->additionalField)->select("stock_local")->first(),
               "inventory" => Inventory::where("id", $item->inventory)->select("sale_price")->first(),
               "variation" => Variation::where("parent_sku", $item->variation)->select("parent_sku")->first(),
               "status" => $item->status,
               "report" => $item->report,
            ]);
         } catch ( Exception $e ) {
            $error = $e->getMessage();
         }

         $irow++;
      }

      return response()->json([ 
         "data" => $return 
      ]);
   }

}
