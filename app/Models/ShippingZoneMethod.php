<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingZoneMethod extends Model
{
   use HasFactory;

   protected $fillable = [
      'id', 
      'title',
      'is_enabled',
      'created_at', 
      'updated_at'
   ];

}
