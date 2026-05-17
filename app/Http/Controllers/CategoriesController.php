<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\Categories;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoriesController extends Controller
{

   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function index(Request $request)
   {
      $categorie_name = $request->name;
      $categorie_slug = $request->slug;
      $categories = Categories::where('name', 'LIKE', "%$categorie_name%")
         ->where('slug', 'LIKE', "%$categorie_slug%")
         ->orderBy("id", "asc")
         ->paginate(20);

      $rutaImagen = env("APP_URL").'/categories/';

      return view('categories.index', [
         'categories' => $categories,
         'rutaImagen' => $rutaImagen
      ]);
   }

   /**
    * Show the form for creating a new resource.
    *º
   * @return \Illuminate\Http\Response
   */
   public function create()
   {
      $all_categories = Categories::all();
      return view('categories.create', compact('all_categories'));
   }

   /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $category = new Categories;
      $category->name = $request->name_category;
      $category->description = $request->description_category;
      $category->body = $request->body_category;
      $category->product_orders = $request->product_orders;
      $category->products_number = $request->products_number;
      $category->parent_id = $request->parent_category;
      $category->rating = $request->rating;
      $category->keywords = $request->keywords;

      if ($request->slug_category == NULL) {
         $category->slug = Str::slug($request->name_category);
      } else {
         $category->slug = $request->slug_category;
      }
      $category->publish = $request->publish_category;
      $category->editor_message = $request->category_editor;

      if ($request->hasFile('image')) {
         $imagen = $request->file('image');
         $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
         $rutaImagen = public_path('categories/' . $nombreImagen);
         $imagen->move(public_path('categories'), $nombreImagen);
         $category->image = $nombreImagen;
      }

      $category->save();

      return redirect()->route('categories.edit', $category);
   }

   /**
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function edit(Categories $category)
   {
      $all_categories = Categories::all();

      return view('categories.edit', [
         'category' => $category,
         'all_categories' => $all_categories
      ]);
   }

   /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function update(Request $request, Categories $category)
   {
      $category->update([
         'name' => $request->name_category,
         'description' => $request->description_category,
         'body' => $request->body_category,
         'product_orders' => $request->product_orders,
         'products_number' => $request->products_number,
         'parent_id' => $request->parent_category,
         'rating' => $request->rating,
         'publish' => $request->publish_category,
         'editor_message' => $request->category_editor,
         'slug' => $request->slug_category,
         'keywords' => $request->keywords,
      ]);

      if ($request->hasFile('image')) {
         $imagen = $request->file('image');
         $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
         $rutaImagen = public_path('categories/' . $nombreImagen);
         $imagen->move(public_path('categories'), $nombreImagen);
         $category->image = $nombreImagen;
      }

      $category->save();

      return redirect()->route('categories.edit', $category);
   }

   /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function destroy(Request $request, Categories $category)
   {
      $category->delete();

      return back();
   }

   public function getCategories()
   {
      $categories = Categories::with('children')
         ->whereNull('parent_id')
         ->cursor()
         ->remember(6000);

      return $this->buildTree($categories);
   }

   public function getCategoriesJson()
   {
      $categories = Categories::cursor()->remember(6000);
      return json_encode($categories);
   }

   public function getCategory($id)
   {
      $categories = Categories::with('children')->where('id', $id)->get();

      return $this->buildTree($categories);
   }

   public function getCategorySlug($slug)
   {
      $category = Categories::select('id','name','publish','slug','image')
         ->where('slug', $slug)
         ->where('publish', 'true')
         ->first();
         
      return response()->json($category);
   }

   public function getCategoryByParentId($parent_id)
   {
      $categories = Categories::with('children')->where('parent_id', $parent_id)->cursor()->remember(6000);
      return json_encode($categories);
   }

   public function getCategoriesAll()
   {
      $categories = Categories::with('children')
         ->whereNotNull('parent_id')
         ->get();

      return $this->buildTree($categories);
   }

   public function getCategoriesBuildTree($cat_id)
   {
      $categories = Categories::with('children')
         ->whereNotNull('parent_id')
         ->where('parent_id', $cat_id)
         ->get();

      return $this->buildTree($categories);
   }

   private function buildTree($categories)
   {
      $tree = [];

      foreach ($categories as $category) {
         $children = $category->children;
         if ($children->isNotEmpty()) {
            $category->children = $this->buildTree($children);
         }

         $tree[] = $category;
      }

      return $tree;
   }

   public function saveMenuHTML(Request $request, $id)
   {
      $category = Categories::findOrFail($id);
      $category->menu_html = $request->menu_html;
      $category->save();

      return response()->json("Menu Guardado");
   }

   public function getParentCategories($childCategoryId)
   {
      $childCategory = Categories::findOrFail($childCategoryId);
      $parentCategories = $childCategory->getParentCategories();

      return $parentCategories;
   }

   public function obtenerPorCategoria($id)
   {
      $categoryID = $id;
      $products = Product::all();

      $productos = $products->filter(function ($product) use ($categoryID) {
         if ( $product->categories_id !== "[]" and $product->categories_id !== null ){
            if ( is_array($product->categories_id) === false ) 
               $categoryIds = json_decode($product->categories_id);
               else $categoryIds = $product->categories_id;
            if ( is_array($categoryIds) ){
               return in_array($categoryID, $categoryIds);
            }
         }
         $categoryIds = json_decode($product->categories_id, true);
         if ($categoryIds !== null) {
            return in_array($categoryID, $categoryIds);
         }
         return false;
      })->values();

      return response()->json($productos);
   }

   public function updateStatus(Request $request, $id)
   {
      $category = Categories::find($id);

      if (!$category) {
         return response()->json(['error' => 'Producto no encontrado'], 404);
      }

      $category->publish = $request->input('published');
      $category->save();

      return response()->json(['message' => 'Estado de la categoria actualizado correctamente']);
   }

   public function deleteImageCat($id)
   {
      $category = Categories::find($id);
      $category->image = NULL;
      $category->save();

      return response()->json(['message' => 'Valor de eliminado con éxito']);
   }

   public function getCategoriesTree($category_id, $level)
   {
      if($category_id == '*') $where = "where cat1.parent_id is null";
      else $where = "where cat" . $level . ".id = '" . $category_id . "'";

      $categories = DB::select("select 
         cat1.id as cat1_id, cat1.name as cat1_name, cat1.image as cat1_image, cat1.slug as cat1_slug, 
         cat2.id as cat2_id, cat2.name cat2_name, cat2.image as cat2_image, cat2.slug as cat2_slug, 
         cat3.id as cat3_id, cat3.name as cat3_name, cat3.image as cat3_image, cat3.slug as cat3_slug, 
         if ( isnull(cat3.id), if ( isnull(cat2.id), cat1.id, cat2.id ), cat3.id ) as cat_id, 
         if ( isnull(cat3.name), if ( isnull(cat2.name), cat1.name, cat2.name ), cat3.name ) as cat_name,  
         if ( isnull(cat3.image), if ( isnull(cat2.image), cat1.image, cat2.image ), cat3.image ) as cat_image, 
         if ( isnull(cat3.slug), if ( isnull(cat2.slug), cat1.slug, cat2.slug ), cat3.slug ) as cat_slug 
      from categories as cat1 
         left join categories as cat2 on cat2.id = cat1.parent_id
         left join categories as cat3 on cat3.id = cat2.parent_id
      " . $where . ";");

      return response()->json($categories);
   }

   /**
    * Display a listing of the resource.
    *
    */
   public function getTotalCategories($level = "", $cat_id = "")
   {
      $response = [];
      
      if ( $level === "0" ){
         $response = DB::select("
            SELECT 
               if(n1.id is null, n2.id, n1.id) as cat_id, 
               if(n1.name is null, n2.name, n1.name) as cat_name,
               if(n1.slug is null, n2.slug, n1.slug) as cat_slug,
               count(if(n1.id is null, n2.id, n1.id)) as total
            FROM products
               inner join categories as n3 on n3.id = json_extract(replace(products.categories_id, '\"', ''), '$[0]')
               inner join categories as n2 on n2.id = n3.parent_id
               left join categories as n1 on n1.id = n2.parent_id
            where products.publish = 1
            group by if(n1.id is null, n2.id, n1.id), if(n1.name is null, n2.name, n1.name)
            order by count(if(n1.id is null, n2.id, n1.id)) desc;
         ");
      }

      if ( $level === "1" ){
         $response = DB::select("
            SELECT 
               if(n2.id = {$cat_id}, n3.id, n2.id) as cat_id, 
               if(n2.id = {$cat_id}, n3.name, n2.name) as cat_name,
               if(n2.id = {$cat_id}, n3.slug, n2.slug) as cat_slug,
               if(n1.id is null, n2.id, n1.id) as n1_id, 
               if(n1.name is null, n2.name, n1.name) as n1_name,
               if(n1.slug is null, n2.slug, n1.slug) as n1_slug,
               count(if(n2.id = {$cat_id}, n3.id, n2.id)) as total
            FROM products
               inner join categories as n3 on n3.id = json_extract(replace(products.categories_id, '\"', ''), '$[0]')
               inner join categories as n2 on n2.id = n3.parent_id
               left join categories as n1 on n1.id = n2.parent_id
            where if(n1.id is null, n2.id, n1.id) = {$cat_id} and products.publish = 1
            group by if(n2.id = {$cat_id}, n3.id, n2.id), if(n2.id = {$cat_id}, n3.name, n2.name),
               if(n1.id is null, n2.id, n1.id), if(n1.name is null, n2.name, n1.name)
            order by count(if(n2.id = 95, n3.id, n2.id)) desc;
         ");
      }

      if ( $level === "2" ){
         $response = DB::select("
            SELECT 
               n3.id as cat_id, n3.name as cat_name, n3.slug as cat_slug,
               n2.id as n2_id, n2.name as n2_name, n2.slug as n2_slug,
               n1.id as n1_id, n1.name as n1_name, n1.slug as n1_slug,
               count(n3.id) as total
            FROM products
               inner join categories as n3 on n3.id = json_extract(replace(products.categories_id, '\"', ''), '$[0]')
               inner join categories as n2 on n2.id = n3.parent_id
               left join categories as n1 on n1.id = n2.parent_id
            where n2.id = {$cat_id} and products.publish = 1
            group by n3.id, n3.name
            order by count(n3.id) desc;
         ");
      }

      return response()->json($response);
   }

   /**
    * Display a listing of the resource.
    *
    */
   public function getCategoriesGroup($cat_id = "", $level = 0)
   {
      $response = [];

      if ( $level === "0" ){
         $response = DB::select("
            select 
               cat1.id as cat1_id, cat1.name as cat1_name, cat1.slug as cat1_slug, 
               cat2.id as cat2_id, cat2.name as cat2_name, cat2.slug as cat2_slug, 
               if(cat3.id is null, cat2.id, cat3.id) as cat_id, 
               if(cat3.name is null, cat2.name, cat3.name) as cat_name,
               if(cat3.slug is null, cat2.slug, cat3.slug) as cat_slug 
            from 
               (select id,name,slug from categories where parent_id is null) as cat1
               inner join (select id,name,parent_id,slug from categories where not parent_id is null) as cat2 on cat2.parent_id = cat1.id
               left join (select id,name,parent_id,slug from categories where not parent_id is null) as cat3 on cat3.parent_id = cat2.id
            group by cat1.id, cat1.name 
            order by cat1.id asc, cat2.id asc;");
      }

      if ( $level === "1" ){
         $response = DB::select("
            select 
               cat1.id as cat1_id, cat1.name as cat1_name, cat1.slug as cat1_slug, 
               cat2.id as cat2_id, cat2.name as cat2_name, cat2.slug as cat2_slug, 
               if(cat3.id is null, cat2.id, cat3.id) as cat_id, 
               if(cat3.name is null, cat2.name, cat3.name) as cat_name,
               if(cat3.slug is null, cat2.slug, cat3.slug) as cat_slug 
            from 
               (select id,name,slug from categories where parent_id is null) as cat1
               inner join (select id,name,parent_id,slug from categories where not parent_id is null) as cat2 on cat2.parent_id = cat1.id
               left join (select id,name,parent_id,slug from categories where not parent_id is null) as cat3 on cat3.parent_id = cat2.id
            where cat1.id = {$cat_id}
            group by cat2.id, cat2.name 
            order by cat1.id asc, cat2.id asc;");
      }

      if ( $level === "2" ){
         $response = DB::select("
            select 
               cat1.id as cat1_id, cat1.name as cat1_name, cat1.slug as cat1_slug, 
               cat2.id as cat2_id, cat2.name as cat2_name, cat2.slug as cat2_slug, 
               if(cat3.id is null, cat2.id, cat3.id) as cat_id, 
               if(cat3.name is null, cat2.name, cat3.name) as cat_name,
               if(cat3.slug is null, cat2.slug, cat3.slug) as cat_slug 
            from 
               (select id,name,slug from categories where parent_id is null) as cat1
               inner join (select id,name,parent_id,slug from categories where not parent_id is null) as cat2 on cat2.parent_id = cat1.id
               left join (select id,name,parent_id,slug from categories where not parent_id is null) as cat3 on cat3.parent_id = cat2.id
            where cat2.id = {$cat_id}
            group by if(cat3.id is null, cat2.id, cat3.id), if(cat3.name is null, cat2.name, cat3.name) 
            order by cat1.id asc, cat2.id asc;");
      }

      return response()->json($response);
   }

}
