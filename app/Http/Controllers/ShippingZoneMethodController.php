<?php

namespace App\Http\Controllers;

use App\Models\ShippingZoneMethod;
use App\Models\ShippingMethod;
use App\Models\ShippingClass;
use App\Models\ShippingZoneLocation;
use App\Models\ShippingCondition;
use App\Models\ShippingRule;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShippingZoneMethodController extends Controller
{
   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function index(Request $request)
   {
      $data = [];

      $data["filter_title"] = $request->filter_title;
      // if (is_null($request->filter_is_enabled)) $data["filter_is_enabled"] = $request->filter_title;
      // if ($request->filter_is_enabled == "on") $data["filter_is_enabled"] = 1;
      // if ($request->filter_is_enabled == "off") $data["filter_is_enabled"] = 0;

      $data["zonem"] = [];
      $data["operation"] = "new";
      $data["new_id"] = intval(ShippingZoneMethod::all()->max("id")) + 1;
      $data["methods"] = json_decode(ShippingMethod::all(), true);
      $shippingZoneMethod = ShippingZoneMethod::latest()
         ->where("title", "like", "%{$data["filter_title"]}%")
         // ->where("is_enabled", "like", "%{$data["filter_is_enabled"]}%")
         ->get();
      $data["zonesm"] = json_decode($shippingZoneMethod, true);

      return view('shipping_costs.zoneMethod', $data);
   }

   /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $shippingZoneMethod = new ShippingZoneMethod();
      $shippingZoneMethod->title = $request->title;
      $shippingZoneMethod->is_enabled = $request->is_enabled == "on" ? 1 : 0;
      $shippingZoneMethod->save();

      return redirect("shippingzonemethods")->with('status', '');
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
      $data["filter_title"] = null;
      $data["operation"] = "new";
      $data["method_id"] = $id;

      $data["zonem"] = json_decode(ShippingZoneMethod::where("id", "=", $id)->first(), true);
      $data["zonesm"] = json_decode(ShippingZoneMethod::all(), true);
      $data["classes"] = json_decode(ShippingClass::all(), true);
      $data["conditions"] = json_decode(ShippingCondition::all(), true);
      $data["new_id"] = intval(ShippingRule::all()->max("id")) + 1;

      $data["rules"] = [];
    $rules = DB::table('shipping_rules')
       ->join('shipping_zone_methods', 'shipping_zone_methods.id', '=', 'shipping_rules.method_id')
       ->join('shipping_classes', 'shipping_classes.id', '=', 'shipping_rules.class_id')
       ->join('shipping_conditions', 'shipping_conditions.id', '=', 'shipping_rules.condition')
       ->where('shipping_rules.method_id', '=', $id)
       ->select('shipping_rules.*', 'shipping_classes.class as nameClass', 'shipping_conditions.name as nameCondition')
       ->orderBy('shipping_rules.id')
       ->get();
      $data["rules"] = json_decode($rules, true);

      return view('shipping_costs.zoneMethodEdit', $data);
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
      $is_enabled = $request->is_enabled == "on" ? 1 : 0;
      ShippingZoneMethod::where('id', '=', $id)
         ->update([
            'title' => $request->title,
            'is_enabled' => $is_enabled
         ]);

      return redirect("shippingzonemethods")->with('status', '');
   }

   /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function destroy($id)
   {
      $shippingZoneMethod = ShippingZoneMethod::find($id);
      if ($shippingZoneMethod) $shippingZoneMethod->delete();

      return redirect("shippingzonemethods")->with('status', '');
   }
}
