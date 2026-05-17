<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;

class Product extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = [
        'id',
        'name',
        'seo',
        'woo_product_id',
        'supplier_id',
        'brand_id',
        'sku',
        'price',
        'internal_data',
        'dimensions',
        'status',
        'short_description',
        'description',
        'tax_class',
        'tags_id',
        'categories_id',
        'attributes',
        'product_type',
        'images',
        'pdfs',
        'related_ids',
        'related_blogs',
        'additional_id',
        'user_id',
        'weight',
        'publish',
        'shipping_class',
        'translate_status',
        'images_backup',
        'images_0',
        'images_1',
        'images_2',
        'images_3',
        'images_4',
        'images_5',
        'images_6',
        'images_7',
        'images_8',
        'images_9',
        'images_10',
        'images_11',
        'images_12',
        'images_13',
        'images_14',
        'images_15',
        'images_16',
        'images_17',
        'images_18',
        'images_19',
        'images_20',
    ];

    protected $casts = [
        'attributes' => 'json',
        'dimensions' => 'json',
        'tags_id' => 'json',
        'categories_id' => 'json',
        'internal_data' => 'json',
    ];

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }
    public function additional_field()
    {
        return $this->belongsTo(AdditionalField::class);
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function variations()
    {
        return $this->hasMany(Variation::class, 'parent_sku', 'sku');
    }
    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'sku', 'sku');
    }
    public function traducciones()
    {
        return $this->hasMany(Translations::class, 'for_id', 'sku');
    }

    public function regular_price($sku)
    {
        $regular_price = 0;
        $inventory_product = Inventory::where('sku', $sku)->first();
        $regular_price = $inventory_product->regular_price;

        return $regular_price;
    }

    // En tu modelo Product del CRM
    protected static function booted()
    {
        static::updated(function ($product) {
            // Llamar al endpoint para limpiar la caché cuando se actualiza un producto
            self::clearStoreCache('products_' . $product->id);
            self::clearStoreCache('product_data_' . $product->id);
            self::clearStoreCache('product_despublic_' . $product->id);
        });

        static::created(function ($product) {
            // Limpiar caché de listas de productos
            self::clearStoreCache('products_list');
            self::clearStoreCache('product_data_' . $product->id);
            self::clearStoreCache('product_despublic_' . $product->id);
        });
    }

    protected static function clearStoreCache($cacheKey = null)
    {
        // Implementar la llamada al API endpoint aquí
        $storeApiUrl = env('URL_STORE') . '/api/clear-cache';
        $apiToken = config('services.store.api_token');

        $client = new \GuzzleHttp\Client();

        try {
            $payload = [];
            if ($cacheKey) {
                $payload['cache_key'] = $cacheKey;
            }

            $client->post($storeApiUrl, [
                'headers' => [
                    'X-API-TOKEN' => $apiToken,
                    'Accept' => 'application/json'
                ],
                'json' => $payload
            ]);
        } catch (\Exception $e) {
            Log::error('Error al limpiar el caché de la tienda: ' . $e->getMessage());
        }
    }
}
