<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Automattic\WooCommerce\Client;
use Illuminate\Http\Request;

class AttributesController extends Controller
{
   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function index(Request $request)
   {
      $attribute_name = $request->name;
      $attribute_slug = $request->search_trads;
      $attributes = Attribute::where('name', 'LIKE', "%$attribute_name%")->where('slug', 'LIKE', "%$attribute_slug%")->orderBy('name')->latest()->paginate(10);
      return view('attributes.index', [
         'Attributes' => $attributes,
      ]);
   }

   public function getAttributes()
   {
      $attributes = Attribute::all();
      return response()->json($attributes->load('attribute_values'));
   }

   public function getAttributeEdit($id)
   {
      $attribute = Attribute::where('id', $id)->first();
      return response()->json($attribute->load('attribute_values'));
   }

   /**
    * Show the form for creating a new resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function create()
   {
      return view('attributes.create', [
         'attributes_values' => AttributeValue::get(),
      ]);
   }

   /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $attribute = new Attribute;
      $attribute->name = $request->public_name;
      $attribute->slug = $request->slug;
      if ($request->slug == null) {
         $attribute->slug = Str::slug($request->public_name);
      } else {
         $attribute->slug = $request->slug;
      }
      $attribute->attribute_type = $request->attribute_type;
      $attribute->categories_filter = $request->categories_filter;
      $attribute->attribute_values_order = $request->attribute_values_order;
      $attribute->search = isset($request->for_search) ? 1 : 0;
      $attribute->woo_id = 0;
      $attribute->save();

      return redirect()->route('attributes.edit', $attribute);
   }

   /**
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function edit(Attribute $attribute)
   {
      return view('attributes.edit', [
         'attribute' => $attribute,
         'attribute_value' => AttributeValue::where('attribute_id', $attribute->id)->first(),
         'attributes_values' => AttributeValue::where('attribute_id', $attribute->id)->get(),
      ]);
   }

   /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function update(Request $request, Attribute $attribute)
   {
      $attribute->update([
         'name' => $request->public_name,
         'slug' => $request->slug,
         'attribute_type' => $request->attribute_type,
         'categories_filter' => $request->categories_filter,
         'attribute_values_order' => $request->attribute_values_order,
         'search' => isset($request->for_search) ? 1 : 0,
      ]);
      if (count(AttributeValue::where('attribute_id', $attribute->id)->get()) > 0) {
         AttributeValue::where('attribute_id', $attribute->id)->first()->update($request->all());
      }

      return redirect()->route('attributes.edit', $attribute);
   }

   public function createAtribute(Request $request)
   {
      $attribute = new Attribute;
      $attribute->name = $request->name;
      $attribute->slug = $request->slug;
      $attribute->attribute_type = $request->attribute_type;
      $attribute->save();
      return response($attribute);
   }

   public function deleteValue($id)
   {
      $attributeValue = AttributeValue::find($id);

      $attributeValue->delete();

      return response()->json(['message' => 'Valor de eliminado con éxito']);
   }

   /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function destroy(Request $request, Attribute $attribute)
   {
      // Eliminar los valores del attributo primero
      $attribute->delete();
      return back();
   }

   public function syncAttributesCRM()
   {
      $all_attributes = Attribute::all();

      $woocommerce = new Client(
         env('WEB_DOMAIN'), // Reemplaza con la URL de tu tienda WooCommerce
         env('CONSUMER_KEY'), // Reemplaza con tu Consumer Key (CK)
         env('CONSUMER_SECRET'), // Reemplaza con tu Consumer Secret (CS)
         [
               'timeout' => 240,
               'version' => 'wc/v3',
               //    'verify_ssl' => false
         ],
      );
      // Obtener todos los atributos
      $attributes = $woocommerce->get('products/attributes');
      $valorBuscado = 'Pruebita2';
      foreach ($all_attributes as $key => $attribute) {
         $resultado = array_filter($attributes, function ($objeto) use ($attribute) {
               return $objeto->name === $attribute->name;
         });
         if (count($resultado) > 0) {
               echo "El valor buscado existe en el array de objetos<br>";
         } else {
               $createAttributes = [
                  'name' => $attribute->name,
                  'order_by' => 'menu_order',
                  'has_archives' => true
               ];
               $woo_attribute = $woocommerce->post('products/attributes', $createAttributes);
               $attribute->woo_id = $woo_attribute->id;
               $attribute->save();
               print_r($woo_attribute->id);
         }
      }
   }

   public function getAttributesSearch()
   {
      return response()->json(Attribute::where("search", 1)->get());
   }

}
