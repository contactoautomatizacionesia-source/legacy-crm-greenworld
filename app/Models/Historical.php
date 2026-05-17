<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historical extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'order_date',
        'order_total',
        'delivery_name',
        'delivery_address',
        'delivery_city',
        'delivery_state',
        'delivery_postal_code',
        'delivery_email',
        'delivery_phone',
        'delivery_country_code',
        'billing_name',
        'billing_vat_id',
        'billing_address',
        'billing_city',
        'billing_state',
        'billing_postal_code',
        'billing_email',
        'billing_phone',
        'billing_country_code',
        'shipping_costs',
        'product_gtin',
        'product_sku',
        'product_name',
        'product_qty',
        'product_brand',
        'currency',
        'order_total_eur',
    ];

}
