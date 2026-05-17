<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TokenController extends Controller
{
    public function generateToken(Request $request)
    {
        // Realiza una solicitud a la API REST de WordPress para generar el token
        $response = Http::post('https://mundoenverde.com/wp-json/jwt-auth/v1/token', [
            'username' => "davison",
            'password' => "D@vison1105",
        ]);

        // Obtén el token de la respuesta
        dd($response->json());
        $token = $response->json('token');

        return response()->json(['token' => $token]);
    }
}