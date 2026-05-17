<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderProduct;
use App\Models\Order;

class OrderProductsController extends Controller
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
        $order = Order::findOrFail($request->product_order_id);
        $order->shipping_total = $request->shipping_costs;
        $order->discount_total = $request->discount;
        $order->save();

        if($request->productName){
            $products = $request->productName;
            $productQuantity = $request->productQuantity;
            $productPrice = $request->productPrice;
            $order_product_id = $request->order_product_id;
            foreach ($products as $key => $product) {
                OrderProduct::updateOrCreate(
                    ['id' => $order_product_id[$key]],
                        [
                            'order_id' => $request->product_order_id,
                            'order_product' => $products[$key],
                            'order_quantity' => $productQuantity[$key],
                            'order_price' => $productPrice[$key],
                        ] 
            );
            }
        }

        return redirect()->back();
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
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(OrderProduct $product_order)
    {
        $product_order->delete();

        return redirect()->back();
    }

    public function deleteAPI($id)
    {
        $product_order = OrderProduct::findOrFail($id);
        $product_order->delete();

        return response('Producto Eliminado Correctamente');
    }
}
