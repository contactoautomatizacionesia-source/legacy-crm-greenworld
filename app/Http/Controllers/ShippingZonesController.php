<?php

namespace App\Http\Controllers;
use App\Http\Controllers\CountriesController;

use App\Models\ShippingZone;
use App\Models\Country;
use App\Models\City;
use App\Models\Province;

use Illuminate\Http\Request;

class ShippingZonesController extends Controller
{
   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function index(Request $request)
   {
      $data = [];
      $data["provinces"] = [];

      $data["filter_name"] = $request->filter_name;
      $data["filter_country_id"] = $request->filter_country_id;
      $data["filter_province_id"] = $request->filter_province_id;
      if (!is_null($request->filter_country_id)) {
         $data["provinces"] = json_decode(Province::where("code", "like", "%{$data["filter_country_id"]}%")->orderBy("name", "asc")->get(), true);
      }

      $data["zone"] = [];
      $data["operation"] = "new";
      $data["new_id"] = intval(ShippingZone::all()->max("id")) + 1;
      $data["countries"] = json_decode(json_encode((new CountriesController())->getCountries(), JSON_UNESCAPED_UNICODE), true);
      $data["countries"] = $data["countries"]["original"];

      $zones = ShippingZone::select("shipping_zones.*", "countries.name as country", "provinces.name as province")
         ->join("countries", "countries.code", "=", "shipping_zones.country_id")
         ->join("provinces", "provinces.id", "=", "shipping_zones.province_id")
         ->orderBy('name', 'asc')
         ->where("shipping_zones.name", "like", "%{$data["filter_name"]}%")
         ->where("shipping_zones.country_id", "like", "%{$data["filter_country_id"]}%")
         ->where("shipping_zones.province_id", "like", "%{$data["filter_province_id"]}%")
         ->paginate(20);
      $data["zones"] = $zones;

      return view('shipping_costs.zone', $data);
   }

   /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $ShippingZone = new ShippingZone();
      $ShippingZone->name = $request->name;
      $ShippingZone->country_id = $request->country_id;
      $ShippingZone->province_id = $request->province_id;
      $ShippingZone->save();

      return redirect("shippingzones")->with('status', 'Región guardada satisfactoriamente');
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
      $data["filter_country_id"] = null;
      $data["filter_province_id"] = null;

      $data["operation"] = "edit";
      $data["zone"] = json_decode(ShippingZone::where("id", "=", $id)->first(), true);
      $data["countries"] = json_decode(Country::orderBy("name", "asc")->get(), true);
      $data["provinces"] = json_decode(Province::where("code", $data["zone"]["country_id"])->orderBy("name", "asc")->get(), true);

      $zones = ShippingZone::select("shipping_zones.*", "countries.name as country", "provinces.name as province")
         ->join("countries", "countries.code", "=", "shipping_zones.country_id")
         ->join("provinces", "provinces.id", "=", "shipping_zones.province_id")
         ->orderBy('name', 'asc')
         ->paginate(15);
      $data["zones"] = $zones;

      $data["new_id"] = intval(ShippingZone::all()->max("id")) + 1;

      return view('shipping_costs.zone', $data);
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
      ShippingZone::where('id', '=', $id)
         ->update([
            'name' => $request->name,
            'country_id' => $request->country_id,
            'province_id' => $request->province_id
         ]);

      return redirect("shippingzones")->with('status', 'Región actualizada satisfactoriamente');
   }

   /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function destroy($id)
   {
      $ShippingZone = ShippingZone::find($id);
      if ($ShippingZone) $ShippingZone->delete();

      return redirect("shippingzones")->with('status', 'Región eliminada satisfactoriamente');
   }
}
