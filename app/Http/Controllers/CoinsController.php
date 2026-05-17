<?php

namespace App\Http\Controllers;

use App\Models\Coin;

class CoinsController extends Controller
{

    public function getCoins()
    {
        $coins = Coin::cursor()
            ->map(function ($coins) {
                return [
                    "code" => $coins->code,
                    "name" => $coins->name,
                    "abreviatura" => $coins->abreviatura
                ];
            })->remember(6000);

        return json_encode($coins);
        // return response()->json($coins);
    }
}
