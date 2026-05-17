<?php

namespace App\Http\Controllers;

use App\Models\ShippingRule;
use App\Models\ShippingClass;
use App\Models\ShippingCondition;
use App\Models\ShippingZoneMethod;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShippingRuleController extends Controller
{

   /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $shippingZoneMethod = [
         "method_id" => $request->method_id,
         "class_id" => $request->class_id,
         "condition" => $request->condition,
         "rango_min" => $request->rango_min,
         "rango_max" => $request->rango_max,
         "coste" => $request->coste,
         "coste_unit" => $request->coste_unit
      ];

      $this->new($shippingZoneMethod);

      return redirect("shippingzonemethods/".$request->method_id."/edit?")->with('status', 'Reglada procesada satisfactoriamente');
   }

   /**
    * Remove the specified resource from storage.
    *
    */
   public function new ($shippingRule){
      $shipRule = ShippingRule::where("method_id", $shippingRule["method_id"])
                     ->where("class_id", $shippingRule["class_id"])
                     ->where("condition", $shippingRule["condition"])
                     ->where("rango_min", $shippingRule["rango_min"])
                     ->where("rango_max", $shippingRule["rango_max"])
                     ->first();
      if (is_null($shipRule)){
         ShippingRule::create([
            "method_id" => $shippingRule["method_id"],
            "class_id" => $shippingRule["class_id"],
            "condition" => $shippingRule["condition"],
            "rango_min" => $shippingRule["rango_min"],
            "rango_max" => $shippingRule["rango_max"],
            "coste" => $shippingRule["coste"],
            "coste_unit" => $shippingRule["coste_unit"]
         ]);
      } else {
         ShippingRule::where("id", $shipRule->id)->update([
            "method_id" => $shippingRule["method_id"],
            "class_id" => $shippingRule["class_id"],
            "condition" => $shippingRule["condition"],
            "rango_min" => $shippingRule["rango_min"],
            "rango_max" => $shippingRule["rango_max"],
            "coste" => $shippingRule["coste"],
            "coste_unit" => $shippingRule["coste_unit"]
         ]);
      }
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
      $data["method_id"] = explode("-", $id)[1];
      $data["rule_id"] = explode("-", $id)[0];

      $data["zonem"] = json_decode(ShippingZoneMethod::where("id", "=", $data["method_id"])->first(), true);

      $data["classes"] = json_decode(ShippingClass::all(), true);
      $data["conditions"] = json_decode(ShippingCondition::all(), true);
      $data["new_id"] = intval(ShippingRule::all()->max("id")) + 1;

      $data["rule"] = [];
      $rule = DB::table('shipping_rules')
         ->join('shipping_zone_methods', 'shipping_zone_methods.id', '=', 'shipping_rules.method_id')
         ->join('shipping_classes', 'shipping_classes.id', '=', 'shipping_rules.class_id')
         ->join('shipping_conditions', 'shipping_conditions.id', '=', 'shipping_rules.condition')
         ->where('shipping_rules.method_id', '=', $data["method_id"])
         ->where('shipping_rules.id', '=', $data["rule_id"])
         ->select('shipping_rules.*', 'shipping_classes.class as nameClass', 'shipping_conditions.name as nameCondition')
         ->first();
      $data["rule"] = (array) $rule;

      $data["rules"] = [];
      $rules = DB::table('shipping_rules')
         ->join('shipping_zone_methods', 'shipping_zone_methods.id', '=', 'shipping_rules.method_id')
         ->join('shipping_classes', 'shipping_classes.id', '=', 'shipping_rules.class_id')
         ->join('shipping_conditions', 'shipping_conditions.id', '=', 'shipping_rules.condition')
         ->where('shipping_rules.method_id', '=', $data["method_id"])
         ->select('shipping_rules.*', 'shipping_classes.class as nameClass', 'shipping_conditions.name as nameCondition')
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
      ShippingRule::where('id', '=', $request->id)
         ->update([
            "method_id" => $request->method_id,
            "class_id" => $request->class_id,
            "condition" => $request->condition,
            "rango_min" => $request->rango_min,
            "rango_max" => $request->rango_max,
            "coste" => $request->coste,
            "coste_unit" => $request->coste_unit
         ]);

      return redirect("shippingzonemethods/".$id."/edit?")->with('status', 'Regla actualizada satisfactoriamente');
   }

   /**
    * Remove the specified resource from storage.
    *
    * @return \Illuminate\Http\Response
    */
   public function destroy($id)
   {
      $shippingRule = ShippingRule::find(explode('-', $id)[0]);
      if ($shippingRule) $shippingRule->delete();

      return redirect("shippingzonemethods/".explode('-', $id)[1]."/edit?")->with('status', '');
   }

}
