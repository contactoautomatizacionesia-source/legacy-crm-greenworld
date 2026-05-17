<?php

namespace App\Http\Controllers;

use App\Models\Selection;
use App\Models\Product;

use Illuminate\Http\Request;

class SelectionsController extends Controller
{
   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function index()
   {
      $selections = Selection::get();

      return view('selections.index', [
         'selections' => $selections
      ]);
   }

   /**
    * Display a listing of the resource.
    *
    */
   public function json(Request $request)
   {
      $selections = Selection::get();

      return response()->json([
         "data" => json_decode($selections, true)
      ]);
   }

   /**
    * Show the form for creating a new resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function create()
   {
      $data = [];
      $data["operation"] = "new";
      $data["products"] = Product::get();

      return view("selections.selection", $data);
   }

   /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $images = [];
      $files = $_FILES;

      if(!file_exists(public_path("config_home"))) {
         mkdir(public_path("config_home"), 0777);
      }

      $selection = Selection::create();
      $id = $selection->id;

      $images["image1"] = [
         "name" => $files["image1"]["name"],
         "full_path" => $files["image1"]["full_path"],
         "type" => $files["image1"]["type"],
         "image_name" =>  "selection_{$id}_image_1.".explode('/', $files['image1']['type'])[1],
         "image" => "config_home/selection_{$id}_image_1.".explode('/', $files['image1']['type'])[1],
         "path" => public_path("config_home")
      ];
         
      $images["image2"] = [
         "name" => $files["image2"]["name"]!="" ? $files["image2"]["name"] : null,
         "full_path" => $files["image2"]["full_path"]!="" ? $files["image2"]["full_path"] : null,
         "type" => $files["image2"]["type"]!="" ? $files["image2"]["type"] : null,
         "image_name" => $files["image2"]['type']!="" ? "selection_{$id}_image_2.".explode('/', $files['image2']['type'])[1] : null,
         "image" => $files["image2"]['type']!="" ? "config_home/selection_{$id}_image_2.".explode('/', $files['image2']['type'])[1] : null,
         "path" => $files["image2"]!="" ? public_path("config_home") : null
      ];

      $images["image3"] = [
         "name" => $files["image3"]["name"]!="" ? $files["image3"]["name"] : null,
         "full_path" => $files["image3"]["full_path"]!="" ? $files["image3"]["full_path"] : null,
         "type" => $files["image3"]["type"]!="" ? $files["image3"]["type"] : null,
         "image_name" => $files["image3"]['type']!="" ? "selection_{$id}_image_3.".explode('/', $files['image3']['type'])[1] : null,
         "image" => $files["image3"]['type']!="" ? "config_home/selection_{$id}_image_3.".explode('/', $files['image3']['type'])[1] : null,
         "path" => $files["image3"]!="" ? public_path("config_home") : null
      ];

      Selection::where("id", $id)
         ->update([
            "title" => $request->title,
            "description" => $request->description,
            "url" => $request->url,
            "url_text" => $request->url_text,
            "products" => json_encode($request->products),
            "images" => json_encode($images)
         ]);

      move_uploaded_file($files["image1"]["tmp_name"], public_path($images['image1']['image']));
      move_uploaded_file($files["image2"]["tmp_name"], public_path($images["image2"]["image"]));
      move_uploaded_file($files["image3"]["tmp_name"], public_path($images["image3"]["image"]));

      return redirect('selections');
   }

   /**
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function edit($id)
   {
      $data = [];
      $data["operation"] = "edit";
      $data["selections"] = Selection::where("id", $id)->first();
      $data["products"] = Product::get();
      $data["images"] = json_decode($data["selections"]->images);

      return view("selections.selection", $data);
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
      $images = [];
      $files = $_FILES;

      if(!file_exists(public_path("config_home"))) {
         mkdir(public_path("config_home"), 0777);
      }

      $selection = Selection::where("id", $id)->first();
      if (isset($selection->images) && !empty($selection->images) ) {
         $images = json_decode($selection->images, true);
         $image1 = $images["image1"];
         $image2 = $images["image2"];
         $image3 = $images["image3"];
      } else {
         $image1 = [];
         $image2 = [];
         $image3 = [];
      }

      if ($files["image1"]["name"] == "") {
         $images["image1"] = $image1;
      } else {
         $images["image1"] = [
            "name" => $files["image1"]["name"],
            "full_path" => $files["image1"]["full_path"],
            "type" => $files["image1"]["type"],
            "image_name" =>  "selection_{$id}_image_1.".explode('/', $files['image1']['type'])[1],
            "image" => "config_home/selection_{$id}_image_1.".explode('/', $files['image1']['type'])[1],
            "path" => public_path("config_home")
         ];
      }
            
      if ($files["image2"]["name"] == "") {
         $images["image2"] = $image2;
      } else {
         $images["image2"] = [
            "name" => $files["image2"]["name"]!="" ? $files["image2"]["name"] : null,
            "full_path" => $files["image2"]["full_path"]!="" ? $files["image2"]["full_path"] : null,
            "type" => $files["image2"]["type"]!="" ? $files["image2"]["type"] : null,
            "image_name" => $files["image2"]['type']!="" ? "selection_{$id}_image_2.".explode('/', $files['image2']['type'])[1] : null,
            "image" => $files["image2"]['type']!="" ? "config_home/selection_{$id}_image_2.".explode('/', $files['image2']['type'])[1] : null,
            "path" => $files["image2"]!="" ? public_path("config_home") : null
         ];
      }

      if ($files["image3"]["name"] == "") {
         $images["image3"] = $image3;
      } else {
         $images["image3"] = [
            "name" => $files["image3"]["name"]!="" ? $files["image3"]["name"] : null,
            "full_path" => $files["image3"]["full_path"]!="" ? $files["image3"]["full_path"] : null,
            "type" => $files["image3"]["type"]!="" ? $files["image3"]["type"] : null,
            "image_name" => $files["image3"]['type']!="" ? "selection_{$id}_image_3.".explode('/', $files['image3']['type'])[1] : null,
            "image" => $files["image3"]['type']!="" ? "config_home/selection_{$id}_image_3.".explode('/', $files['image3']['type'])[1] : null,
            "path" => $files["image3"]!="" ? public_path("config_home") : null
         ];
      }

      Selection::where("id", $id)
         ->update([
            "title" => $request->title,
            "description" => $request->description,
            "url" => $request->url,
            "url_text" => $request->url_text,
            "products" => $request->products,
            "images" => json_encode($images)
         ]);

      if (isset($images['image1'])) 
         if (count($images['image1']) > 0) move_uploaded_file($files["image1"]["tmp_name"], public_path($images['image1']['image']));
      if (isset($images['image2'])) 
         if (count($images['image2']) > 0) move_uploaded_file($files["image2"]["tmp_name"], public_path($images["image2"]["image"]));
      if (isset($images['image3'])) 
         if (count($images['image3']) > 0) move_uploaded_file($files["image3"]["tmp_name"], public_path($images["image3"]["image"]));

      return back();
   }

   /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function destroy(Request $request, $id)
   {
      Selection::where("id", $id)->delete();
      
      return $this->index($request);
   }

   /**
    * Products the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function products($id)
   {
      $selections = Selection::where("id", $id)->first();
      $products = Product::latest()
         ->select("sku", "name", "images")
         ->whereIn("id", json_decode($selections->products, true))->get();

      return response()->json($products);
   }

   /**
    * Get selections products.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function getSelections()
   {
      $selections = Selection::latest("selections.created_at")
         ->select(
            'selections.id', 
            'selections.title', 
            'selections.description',
            'selections.url', 
            'selections.url_text', 
            'selections.products',
            'selections.images'
         )
         ->get();

      // $data = [];
      // foreach ($selections as $row) {
      //    $images = null;

      //    $selection_images = Selection::latest("selections.created_at")
      //       ->select('products.name', 'products.images')
      //       ->join('products', 'selections.products', 'like', DB::raw("concat('%\"', products.id, '\"%')"))
      //       ->where("selections.id", $row->id)
      //       ->get();

      //    foreach($selection_images as $key => $simg) {
      //       if ($key == 0) $images .= isset($simg->images) ? explode(',', $simg->images)[0] : '';
      //       if ($key > 0) $images .= ("," . (isset($simg->images) ? trim(explode(",", $simg->images)[0]) : ""));
      //    }

      //    array_push($data, [
      //       "id" => $row->id,
      //       "title" => $row->title,
      //       "description" => $row->description,
      //       "url" => $row->url,
      //       "url_text" => $row->url_text,
      //       "products" => $row->products,
      //       "images" => $images,
      //    ]);
      // }

      return response()->json($selections);
   }


   /**
    * Products the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function getProducts($id)
   {
      $response = [];

      $selections = Selection::where("id", $id)->first();
      $products = Product::latest()
         ->select(
            'products.id', 'products.sku', 'products.seo', 'products.name', 
            'products.short_description', 'products.product_type', 'products.images',
         )
         ->whereIn("id", json_decode($selections->products, true))
         ->get();
      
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
    * Get selection id.
    *
    * @param  int  $url
    * @return \Illuminate\Http\Response
    */
   public function getSelection($url)
   {
      return response()->json(Selection::where("url", $url)->first());
   }
   
}
