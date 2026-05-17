<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingRule extends Model
{
    use HasFactory;

    protected $fillable = [
      'id', 
      'method_id', 
      'class_id', 
      'condition', 
      'rango_min', 
      'rango_max', 
      'coste', 
      'coste_unit', 
      'created_at', 
      'updated_at', 
   ];

}
