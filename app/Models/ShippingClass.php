<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingClass extends Model
{
   use HasFactory;

   protected $fillable = [
      'id', 
      'class', 
      'slug', 
      'description', 
      'created_at', 
      'updated_at', 
  ];
  
}
