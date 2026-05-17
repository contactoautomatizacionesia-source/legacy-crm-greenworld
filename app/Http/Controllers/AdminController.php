<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    // En el controlador de tu CRM
    public function clearStoreCache()
    {
        $storeApiUrl = env('URL_STORE') . '/api/clear-cache';
        $apiToken = config('services.store.api_token');

        $client = new \GuzzleHttp\Client();

        try {
            $response = $client->post($storeApiUrl, [
                'headers' => [
                    'X-API-TOKEN' => $apiToken,
                    'Accept' => 'application/json'
                ],
                'json' => [
                    // Puedes especificar qué caché limpiar
                    // 'cache_key' => 'home_page_data_...'
                ]
            ]);

            $result = json_decode($response->getBody(), true);

            if ($result['success']) {
                return redirect()->back()->with('status', 'Caché de la tienda limpiado correctamente');
            } else {
                return redirect()->back()->with('status', 'Error al limpiar el caché');
            }
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->with('status', 'No se pudo conectar con la tienda: ' . $e->getMessage());
        }
    }
}
