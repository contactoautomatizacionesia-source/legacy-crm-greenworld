<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOrder extends Model
{
  use HasFactory;

  protected $fillable = [
    'id',
    'variations_id',
    'qty',
    'name',
    'sku',
    'order_id',
    'delivery_fore_cast',
    'price',
    'image'
  ];
}
