<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetaData extends Model
{
    use HasFactory;

    protected $fillable = [
        'woo_product_id', 
        'stock_local', 
        'barcode', 
        'product_coupon', 
        'proxima_entrada_de_stock', 
    ];
}
