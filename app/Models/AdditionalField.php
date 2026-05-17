<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdditionalField extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'sku',
        'product_type',
        'barcode',
        'supplier',
        'internal_id',
        'cash_on_delivery',
        'iva',
        'volume',
        'reference',
        'min_amount',
        'multiple',
        'stock_local',
        'supplier_stock',
        'supplier_purchase_units',
        'date_prox_stock',
        'delivery_place_out_stock',
        'prox_stock',
        'type_management_stock'
    ];
}
