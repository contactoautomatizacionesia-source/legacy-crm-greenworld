<?php

namespace App\Http\Controllers;

use App\Models\ShippingSede;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;

class ShippingSedeController extends Controller
{
    /**
     * Display a listing of the shipping sedes.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = [];

        $data["filter_provider"] = $request->filter_provider;
        $data["filter_city"] = $request->filter_city;
        $data["filter_province"] = $request->filter_province;

        $data["sede"] = [];
        $data["operation"] = "new";
        $data["new_id"] = intval(ShippingSede::all()->max("id")) + 1;

        $shipping_sedes = ShippingSede::latest()
            ->where("provider_name", "like", "%{$data["filter_provider"]}%")
            ->where("pickup_city", "like", "%{$data["filter_city"]}%")
            ->where("pickup_province", "like", "%{$data["filter_province"]}%")
            ->orderBy("id", "asc")
            ->get();
        $data["sedes"] = json_decode($shipping_sedes, true);

        return view('shipping_costs.sede', $data);
    }

    /**
     * Store a newly created shipping sede.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $shippingSede = new ShippingSede();
        $shippingSede->provider_name = $request->provider_name;
        $shippingSede->pickup_address = $request->pickup_address;
        $shippingSede->pickup_city = $request->pickup_city;
        $shippingSede->pickup_province = $request->pickup_province;
        $shippingSede->postal_code = $request->postal_code;
        $shippingSede->country = $request->country;
        $shippingSede->phone = $request->phone;
        $shippingSede->save();

        return redirect("shippingsede");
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

        $data["filter_provider"] = null;
        $data["filter_city"] = null;
        $data["filter_province"] = null;

        $data["operation"] = "edit";
        $data["sede"] = json_decode(ShippingSede::where("id", "=", $id)->first(), true);
        $data["sedes"] = json_decode(ShippingSede::all(), true);
        $data["new_id"] = intval(ShippingSede::all()->max("id")) + 1;

        return view('shipping_costs.sede', $data);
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
        ShippingSede::where('id', '=', $id)
            ->update([
                'provider_name' => $request->provider_name,
                'pickup_address' => $request->pickup_address,
                'pickup_city' => $request->pickup_city,
                'pickup_province' => $request->pickup_province,
                'postal_code' => $request->postal_code,
                'country' => $request->country,
                'phone' => $request->phone
            ]);

        return redirect("shippingsede")->with('status', '');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $shippingSede = ShippingSede::find($id);
        if ($shippingSede) $shippingSede->delete();

        return redirect("shippingsede")->with('status', '');
    }
}
