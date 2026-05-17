<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingZone extends Model
{
    use HasFactory;

    protected $fillable = [
      'id', 
      'name', 
      'country_id',
      'province_id',
      'created_at', 
      'updated_at', 
  ];

}
