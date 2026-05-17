<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShippingCostsController extends Controller
{
    //

    public function index()
    {
        $data = [];

        return view('shipping_costs.index', $data);
    }
}
