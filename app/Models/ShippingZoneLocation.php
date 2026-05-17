<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingZoneLocation extends Model
{
   use HasFactory;

   protected $fillable = [
      'id',
      'name',
      'zone_id',
      'zone_method_id',
      'exceptions',
      'created_at',
      'updated_at'
   ];
}
