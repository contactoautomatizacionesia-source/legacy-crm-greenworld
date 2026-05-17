<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;

class CostumersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $customer = Customer::where('billing_email', $request->billing_email)->first();
        $customer = Customer::updateOrCreate(
            ['billing_email' => $request->billing_email],
            [
                'billing_first_name' => $request->billing_first_name,
                'billing_last_name' => $request->billing_last_name,
                'billing_company' => $request->billing_company,
                'billing_address_1' => $request->billing_address_1,
                'billing_city' => $request->billing_city,
                'billing_state' => $request->billing_state,
                'billing_phone' => $request->billing_phone,
                'billing_observations' => $request->billing_observations,
                'billing_email' => $request->billing_email,
            ]
        );
        $order_customer = Order::where('id',$request->order_id)->first();
        $order_customer->customer_id = $customer->id;
        $order_customer->save();

        return response()->json($customer);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Costumer $costumer)
    {
        $costumer->update([
            'billing_email' => $request->firstName,
            'billing_last_name' => $request->lastName,
            'billing_postcode' => $request->post_code,
            'billing_country' => $request->country,
            'billing_address' => $request->address,
            'billing_city' => $request->city,
            'billing_state' => $request->province,
            'billing_phone' => $request->phone,
            'billing_company' => $request->bussinesName,
        ]);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
