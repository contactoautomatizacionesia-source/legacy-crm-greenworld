<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExportConfig extends Model
{
   use HasFactory;

   protected $fillable = [
      'id',
      'type',
      'product',
      'supplier',
      'brand',
      'variation',
      'inventory',
      'additional_fields',
      'created_at',
      'updated_at'
   ];

}
