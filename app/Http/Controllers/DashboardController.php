<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard controller
     * 
     * 
     */
    public function index(Request $request)
    {
        $data = [];

        $data["user"] = auth()->user();

        return view("dashboard", $data);
    }

}
