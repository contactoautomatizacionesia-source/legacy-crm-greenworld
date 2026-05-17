<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Inventory;

class Variation extends Model
{
    use HasFactory;
    protected $fillable = [
        'parent_sku',
        'sku',
        'name',
        'position',
        'images',
        'short_description',
        'description',
        'inventory_id',
        'attributes',
        'variations',
        'additional_id',
        'weight',
        'shipping_class',
        'internal_data',
        'dimensions',
        'tax_class',
        'publish'
    ];
    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'foreign_key', 'woo_product_id');
    }
    public function additional_field()
    {
        return $this->belongsTo(AdditionalField::class);
    }
    public function prices()
    {
        return $this->belongsTo(inventory::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class, 'parent_sku', 'sku');
    }
}
