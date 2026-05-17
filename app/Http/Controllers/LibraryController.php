<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

use Carbon\Carbon;

use App\Models\Library;
use App\Models\Product;
use App\Models\Variation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rules\Exists;
use Intervention\Image\Facades\Image;
class LibraryController extends Controller
{

   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function index(Request $request)
   {
      $library_name = Str::slug($request->library_search);
      $library = Library::latest()
         ->where('name', 'LIKE', "%$request->library_search%")
         ->get();

      $libreria = [];

      foreach($library as $lib) {
         if(isset($request->visibility)) {
            if($request->visibility==="true") $visibility = true; else $visibility = false;
            if(file_exists(public_path($lib->url))==$visibility) {
               array_push($libreria, [
                  "id" => $lib->id,
                  "name" => $lib->name,
                  "url" => $lib->url,
                  "exists" => $visibility,
               ]);
            }
         } else {
            array_push($libreria, [
               "id" => $lib->id,
               "name" => $lib->name,
               "url" => $lib->url,
               "exists" => file_exists(public_path($lib->url)) ? true : false,
            ]);
         }
      }

      $total = count($libreria);
      $libreria = json_decode(json_encode($libreria));

      $perPage = 15;
      $currentPage = 1;
      $offset = ($currentPage - 1) * $perPage;
      $currentElements = array_slice($libreria, $offset, $perPage, true);
      $libreria = new LengthAwarePaginator($currentElements, $total, $perPage, $currentPage, [
         "path" => $request->url(),
         "query" => $request->query(),
      ]);

      $date = Carbon::now()->format('Y') . '/' . Carbon::now()->format('m');
      $images = File::allFiles(public_path('library-images/'));

      return view('library.index', compact('libreria', 'date'))->with('i', (request()->input('page', 1) - 1) * 5);
   }

   /**
    * Show the form for creating a new resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function create()
   {
      return view('library.create');
   }

   /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
        $image = $request->file('file');

        // Nombre único con extensión webp o jpg (elige el formato que prefieras)
        $FileName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
        $FileName =  $FileName . '.webp';

        // Crear imagen, redimensionar y optimizar
        $img = Image::make($image)
            ->resize(800, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->encode('webp', 75); // Puedes cambiar a 'jpg', 75 si lo prefieres

        // Guardar en public/library-images/
        $path = public_path('library-images/' . $FileName);
        $img->save($path);

        // Guardar en la base de datos
        $imageUpload = new Library();
        $imageUpload->name = $FileName;
        $imageUpload->url = "library-images/{$FileName}";
        $imageUpload->save();

      return response()->json(['success' => $FileName]);
   }

   /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function destroy($id)
   {
      $fileUpload = Library::find($id);
      if(file_exists(public_path($fileUpload->url))) unlink(public_path($fileUpload->url));
      $fileUpload->delete();

      return redirect()->back()->with('success', 'Imagen Eliminada Correctamente');
   }

   /**
    * Remove the specified resource from storage.
    *
    */
   public function deleteVariationImage($id)
   {
      $fileUpload = Library::find($id);
      $fileUpload->delete();

      return response()->json('Imagen Eliminada Correctamente');
   }

   /**
    * Rename resource from storage.
    *
    */
   public function remanufacture() {
      $data["products"] = Product::latest()
         ->select("id", "additional_id", "name", "sku", "images")
         ->whereNotNull("images")
         ->get();

      return view('library.remanufacture', $data);
   }

   /**
    * Rename resource from storage.
    *
    */
   public function json() {
      $products = Product::latest()
         ->whereNotNull("images")
         ->get();

      return response()->json([
         "data" => json_decode($products, true),
      ]);
   }

   /**
    * Backup resource from storage.
    *
    */
   public function backup() {
      $products = Product::latest()
         ->select("id", "additional_id", "name", "sku", "images", "product_type")
         ->whereNotNull("images")
         ->orderBy("id", "asc")
         ->get();

      foreach($products as $item) {
         DB::table('products')
            ->where("id", $item->id)
            ->update(["images_backup" => $item->images]);

         if($item->product_type==='variable') {
            $variations = Variation::where("parent_sku", "like", "%{$item->sku}%")
               ->orderBy("id", "asc")
               ->get();

            foreach($variations as $var) {
               if(!empty($var->images) && (!is_null($var->images)) ) {
                  DB::table('variations')
                     ->where("id", $var->id)
                     ->update(["images_backup" => $var->images]);
               }
            }
         }
      }

      return $this->remanufacture();
   }

   /**
    * Process rename resource from storage.
    *
    */
   public function process() {
      $products = json_decode(Product::orderBy("id", "asc")
         ->get(),
      true);

      foreach($products as $item) {
         $images = "";

         for($i = 0; $i <= 20; $i++) {
            $path = "";
            $image = "";

            if(!empty($item["images_{$i}"]) && (!is_null($item["images_{$i}"])) ) {
               $image = explode("/", $item["images_{$i}"]);
               $name = $image[count($image)-1];
               $extension = explode(".", $name)[1];

               for($j = 1; $j < count($image)-1; $j++) {
                  $path = $path."/".$image[$j];
               }

               if(file_exists(public_path($item["images_{$i}"]))) {
                  if($i===0) $image = "{$path}/{$item["sku"]}.{$extension}";
                  if($i>0) $image = "{$path}/{$item["sku"]}-{$i}.{$extension}";

                  $images .= "{$image},";
                  $update = Product::where("id", $item["id"])->update([
                     "images" => trim($images),
                  ]);

                  if($update) {
                     if(file_exists(public_path($item["images_{$i}"]))) {
                        $from = "{$item["images_{$i}"]}";
                        $to = "{$image}";
                        rename(public_path($from), public_path($to));
                     }
                  }
               } else {
                  if($i===0) $image = "{$path}/{$item["sku"]}.{$extension}";
                  if($i>0) $image = "{$path}/{$item["sku"]}-{$i}.{$extension}";

                  if(file_exists(public_path("{$image}"))) {
                     $images .= "{$image},";
                     $update = Product::where("id", $item["id"])->update([
                        "images" => trim($images),
                     ]);
                  }
               }
            }
         }

         if($item["product_type"]==='variable') {
            $variations = Variation::where("parent_sku", "like", "%{$item["sku"]}%")
               ->orderBy("id", "asc")
               ->get();

            foreach($variations as $var) {
               if(!empty($var->images) && (!is_null($var->images)) ) {
                  $images = explode(",", $var->images);

                  foreach($images as $key => $img) {

                  }
               }
            }
         }

      }

      return $this->remanufacture();
   }

   /**
    * Domnload file zip library.
    */
   public function library_download($file)
   {
      $path = public_path("library-images/".$file);

      return Response::download($path, $file, ['Content-Type: image/png']);
   }

   /**
    * Processes download images.
    *
    */
   public function process_download()
   {
      $products = Product::latest()
         ->select("id", "product_type", "sku", "images")
         ->where("images", "like", "%https%")
         ->get();
      $products = json_decode($products);

      foreach($products as $prod) {
         $url = $prod->images;
         $target = public_path("downloads/");

         $content = "Here is my content";
         $fp = fopen($url, "w");
         fwrite($fp, $content);
         fclose($fp);

         if($prod->product_type === "variable") {
            $variations = Variation::latest()
               ->select("id", "parent_sku", "sku", "images")
               ->where("images", "like", "%https%")
               ->where("parent_sku", "=", $prod->sku)
               ->get();
            $variations = json_decode($variations);

            foreach($variations as $var) {
               $images = "";
            }
         }
      }

      return response()->json([
         "products" => $products
      ]);
   }

   /**
    * Processes download images.
    *
    */
   public function process_rename_images_url()
   {
      $products = Product::latest()
         ->select("id", "product_type", "sku", "images")
         ->where("images", "like", "%https%")
         ->orderBy("sku")
         ->get();
      $products = json_decode($products);

      foreach($products as $prod)
      {
         $images = explode(",", $prod->images);

         foreach($images as $kep => $image)
         {
            $name = basename($image);
            if(strpos($name, "?")) $name = explode("?", $name)[0];

            if(file_exists(public_path("downloads/products/").$name))
            {
               $explode_type = explode(".", $name);
               if($kep == 0) $newname = public_path("downloads/products/").$prod->sku.".".$explode_type[1];
               if($kep > 0) $newname = public_path("downloads/products/").$prod->sku."_".$kep.".".$explode_type[1];
               $oldname = public_path("downloads/products/").$name;

               rename($oldname, $newname);
            }
         }
      }

      $variations = Variation::latest()
         ->select("id", "parent_sku", "sku", "images")
         ->where("images", "like", "%https%")
         ->orderBy("parent_sku")
         ->orderBy("sku")
         ->get();
      $variations = json_decode($variations);

      foreach($variations as $variation)
      {
         $images = explode(",", $variation->images);

         foreach($images as $kev => $image)
         {
            $name = basename($image);
            if(strpos($name, "?")) $name = explode("?", $name)[0];

            if(file_exists(public_path("downloads/variations/").$name))
            {
               $explode_type = explode(".", $name);
               if($kev == 0) $newname = public_path("downloads/variations/").$variation->sku.".".$explode_type[1];
               if($kev > 0) $newname = public_path("downloads/variations/").$variation->sku."_".$kev.".".$explode_type[1];
               $oldname = public_path("downloads/variations/").$name;

               rename($oldname, $newname);
            }
         }
      }

      return response()->json([
         "data" => [
            "products" => $products,
            "variations" => $variations
         ]
      ]);
   }

}
