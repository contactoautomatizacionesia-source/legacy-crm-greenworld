<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Variation;
use App\Models\Product;

class Inventory extends Model
{
    use HasFactory;
    public function variations()
    {
        return $this->hasMany(Variation::class, 'foreign_key', 'woo_product_id');
    }
    public function products()
    {
        return $this->hasMany(Product::class, 'sku', 'sku');
    }
    protected $fillable = [
        'id',
        'parent_id',
        'parent_sku',
        'sku',
        'referencia',
        'name',

        //España
        'precio_de_costo',
        'precio_de_costo_oferta',
        'regular_price',
        'sale_price',
        'gastos_de_gestion',
        'precio_de_transporte',
        //Francia
        '_francia_precio_de_costo',
        '_francia_precio_de_costo_oferta',
        '_francia_regular_price',
        '_francia_sale_price',
        '_francia_gastos_de_gestion',
        '_francia_precio_de_transporte',
        //Portugal
        '_portugal_precio_de_costo',
        '_portugal_precio_de_costo_oferta',
        '_portugal_regular_price',
        '_portugal_sale_price',
        '_portugal_gastos_de_gestion',
        '_portugal_precio_de_transporte',
        //Belgica
        '_belgica_precio_de_costo',
        '_belgica_precio_de_costo_oferta',
        '_belgica_regular_price',
        '_belgica_sale_price',
        '_belgica_gastos_de_gestion',
        '_belgica_precio_de_transporte',
        //Dinamarca
        '_dinamarca_precio_de_costo',
        '_dinamarca_precio_de_costo_oferta',
        '_dinamarca_regular_price',
        '_dinamarca_sale_price',
        '_dinamarca_gastos_de_gestion',
        '_dinamarca_precio_de_transporte',
        //Irlanda
        '_irlanda_precio_de_costo',
        '_irlanda_precio_de_costo_oferta',
        '_irlanda_regular_price',
        '_irlanda_sale_price',
        '_irlanda_gastos_de_gestion',
        '_irlanda_precio_de_transporte',
        //Alemania
        '_alemania_precio_de_costo',
        '_alemania_precio_de_costo_oferta',
        '_alemania_regular_price',
        '_alemania_sale_price',
        '_alemania_gastos_de_gestion',
        '_alemania_precio_de_transporte',
        //Italia
        '_italia_precio_de_costo',
        '_italia_precio_de_costo_oferta',
        '_italia_regular_price',
        '_italia_sale_price',
        '_italia_gastos_de_gestion',
        '_italia_precio_de_transporte',

        'problem_price',
        'imported',
        'restrictions',
        'created_at',
        'updated_at'
    ];
}
