<?php

namespace App\Http\Controllers;

use App\Models\ShippingClass;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;

class ShippingClassController extends Controller
{

   /**
    * Display a listing of the notifys.
    *
    * @return \Illuminate\Http\Response
    */
   public function index(Request $request)
   {
      $data = [];

      $data["filter_class"] = $request->filter_class;
      $data["filter_slug"] = $request->filter_slug;
      $data["filter_description"] = $request->filter_description;

      $data["class"] = [];
      $data["operation"] = "new";
      $data["new_id"] = intval(ShippingClass::all()->max("id")) + 1;
      $shipping_class = ShippingClass::latest()
         ->where("class", "like", "%{$data["filter_class"]}%")
         ->where("slug", "like", "%{$data["filter_slug"]}%")
         ->where("description", "like", "%{$data["filter_description"]}%")
         ->orderBy("id", "asc")
         ->get();
      $data["classes"] = json_decode($shipping_class, true);

      return view('shipping_costs.class', $data);
   }

   /**
    * Store a newly created notify.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $shippingClass = new ShippingClass();
      $shippingClass->class = $request->class;
      $shippingClass->slug = $request->slug;
      $shippingClass->description = $request->description;
      $shippingClass->save();

      return redirect("shippingclass")->with('status', '');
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

      $data["filter_class"] = null;
      $data["filter_slug"] = null;
      $data["filter_description"] = null;

      $data["operation"] = "edit";
      $data["class"] = json_decode(ShippingClass::where("id", "=", $id)->first(), true);
      $data["classes"] = json_decode(ShippingClass::all(), true);
      $data["new_id"] = intval(ShippingClass::all()->max("id")) + 1;

      return view('shipping_costs.class', $data);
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
      ShippingClass::where('id', '=', $id)
         ->update([
            'class' => $request->class,
            'slug' => $request->slug,
            'description' => $request->description
         ]);

      return redirect("shippingclass")->with('status', '');
   }

   /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function destroy($id)
   {
      $shippingClass = ShippingClass::find($id);
      if ($shippingClass) $shippingClass->delete();

      return redirect("shippingclass")->with('status', '');
   }
}
