<?php

namespace App\Http\Controllers;

use App\Models\ShippingAgencyMethod;
// Removed unused models for a simpler CRUD
// use App\Models\ShippingMethod;
// use App\Models\ShippingClass;
// use App\Models\ShippingZoneLocation;
// use App\Models\ShippingCondition;
// use App\Models\ShippingRule;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShippingAgencyMethodController extends Controller
{
    /**
     * Display a listing of the resource and show the form for creating a new one.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = [];

        $data["filter_title"] = $request->filter_title;

        $query = ShippingAgencyMethod::latest();

        if ($data["filter_title"]) {
            $query->where("title", "like", "%{$data["filter_title"]}%");
        }

        $data["agenciesm"] = $query->get();

        // Data for the creation form on the same page
        $data["agencym"] = null; // No specific method selected for editing initially
        $data["operation"] = "new";
        $data["new_id"] = intval(ShippingAgencyMethod::all()->max("id")) + 1;

        return view('shipping_costs.agencyMethod', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $shippingAgencyMethod = new ShippingAgencyMethod();
        $shippingAgencyMethod->title = $request->title;
        $shippingAgencyMethod->is_enabled = $request->has('is_enabled') ? 1 : 0;
        $shippingAgencyMethod->save();

        return redirect("shippingagencymethods")->with('status', 'Método de agencia de envío creado exitosamente!');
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

        // Fetch the specific method for editing
        $data["agencym"] = ShippingAgencyMethod::findOrFail($id);
        $data["operation"] = "edit";

        // Fetch all methods for the list view on the same page
        $data["agenciesm"] = ShippingAgencyMethod::latest()->get();

        // Provide new_id for the 'new' form section, even in edit view
        $data["new_id"] = intval(ShippingAgencyMethod::all()->max("id")) + 1;

        return view('shipping_costs.agencyMethod', $data);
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
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $shippingAgencyMethod = ShippingAgencyMethod::findOrFail($id);
        $shippingAgencyMethod->title = $request->title;
        $shippingAgencyMethod->is_enabled = $request->has('is_enabled') ? 1 : 0;
        $shippingAgencyMethod->save();

        return redirect("shippingagencymethods")->with('status', 'Método de agencia de envío actualizado exitosamente!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $shippingAgencyMethod = ShippingAgencyMethod::findOrFail($id);
        $shippingAgencyMethod->delete();

        return redirect("shippingagencymethods")->with('status', 'Método de agencia de envío eliminado exitosamente!');
    }
}
