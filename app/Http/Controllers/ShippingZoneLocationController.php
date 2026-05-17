<?php

namespace App\Http\Controllers;

use App\Models\ShippingZoneLocation;
use App\Models\ShippingZone;
use App\Models\ShippingZoneMethod;
use App\Models\ShippingType;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;

class ShippingZoneLocationController extends Controller
{
   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function index(Request $request)
   {
      $data = [];

      $data["filter_name"] = $request->filter_name;

      $data["zonel"] = [];
      $data["operation"] = "new";
      $data["new_id"] = intval(ShippingZoneLocation::all()->max("id")) + 1;
      $data["zones"] = json_decode(ShippingZone::all(), true);
      $data["zone_method"] = json_decode(ShippingZoneMethod::where("is_enabled", 1)->get(), true);

      $shippingZoneLocation = DB::select("SELECT shipping_zone_locations.*, 
            shipping_zone_locations.zone_id, shipping_zone_methods.title as titleMethods, '' as zones_html,
            shipping_zone_locations.exceptions, '' as exceptions_html 
         FROM shipping_zone_locations
            inner join shipping_zone_methods 
               on shipping_zone_methods.id = shipping_zone_locations.zone_method_id
         WHERE name like '%" . $data["filter_name"] . "%'");

      foreach ($shippingZoneLocation as $row) {
         $zones_html = "";
         $json_region = json_decode($row->zone_id, true);
         foreach ($json_region as $id) {
            $sz = ShippingZone::where("id", $id)->first();
            $zones_html .= "<p>" . $sz["name"] . "</p>";
         }
         $row->zones_html = $zones_html;

         $exceptions_html = "";
         $json_exceptions = json_decode($row->exceptions, true);
         foreach ($json_exceptions as $id) {
            $sz = ShippingZone::where("id", $id)->first();
            $exceptions_html .= "<p>" . $sz["exceptions"] . "</p>";
         }
         $row->exceptions_html = $exceptions_html;
      }

      $zonesl = new Paginator($shippingZoneLocation, 25);
      $data["zonesl"] = $zonesl;

      return view('shipping_costs.zoneLocation', $data);
   }

   /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $shippingZoneLocation = new ShippingZoneLocation();
      $shippingZoneLocation->name = $request->name;
      $shippingZoneLocation->zone_id = json_encode($request->zone_id);
      $shippingZoneLocation->zone_method_id = $request->zone_method_id;
      $shippingZoneLocation->exceptions = json_encode(isset($request->exceptions) ? $request->exceptions : []);
      $shippingZoneLocation->save();

      return redirect("shippingzonelocations")->with('status', 'Registro procesado satisfactoriamente!');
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
      $data["filter_name"] = null;
      $data["operation"] = "edit";
      $data["new_id"] = intval(ShippingZoneLocation::all()->max("id")) + 1;
      $data["zonel"] = json_decode(ShippingZoneLocation::where("id", "=", $id)->first(), true);
      $data["zones"] = json_decode(ShippingZone::all(), true);
      $data["types"] = json_decode(ShippingType::all(), true);
      $data["zone_method"] = json_decode(ShippingZoneMethod::all(), true);

      $shippingZoneLocation = DB::select("SELECT shipping_zone_locations.*, 
            shipping_zone_locations.zone_id, shipping_zone_methods.title as titleMethods, '' as zones_html, 
            shipping_zone_locations.exceptions, '' as exceptions_html 
         FROM shipping_zone_locations
            inner join shipping_zone_methods 
               on shipping_zone_methods.id = shipping_zone_locations.zone_method_id");

      foreach ($shippingZoneLocation as $row) {
         $zones_html = "";
         $json_region = json_decode($row->zone_id, true);
         foreach ($json_region as $id) {
            $sz = ShippingZone::where("id", $id)->first();
            $zones_html .= "<p>" . $sz["name"] . "</p>";
         }
         $row->zones_html = $zones_html;

         $exceptions_html = "";
         $json_exceptions = json_decode($row->exceptions, true);
         foreach ($json_exceptions as $id) {
            $sz = ShippingZone::where("id", $id)->first();
            $exceptions_html .= "<p>" . $sz["exceptions"] . "</p>";
         }
         $row->exceptions_html = $exceptions_html;
      }

      $zonesl = new Paginator($shippingZoneLocation, 25);
      $data["zonesl"] = $zonesl;

      return view('shipping_costs.zoneLocation', $data);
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
      ShippingZoneLocation::where('id', '=', $id)
         ->update([
            'name' => $request->name,
            'zone_id' => $request->zone_id,
            'zone_method_id' => $request->zone_method_id,
            'exceptions' => isset($request->exceptions) ? $request->exceptions : [],
         ]);

      return redirect("shippingzonelocations")->with('status', '');
   }

   /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function destroy($id)
   {
      $shippingZoneLocation = ShippingZoneLocation::find($id);
      if ($shippingZoneLocation) $shippingZoneLocation->delete();

      return redirect("shippingzonelocations")->with('status', 'Registro borrado satisfactoriamente!');
   }
}
