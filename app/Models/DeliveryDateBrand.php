<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryDateBrand extends Model
{
   use HasFactory;

   protected $fillable = [
      'brand_id',
      'country', 
      'delivery_day',
      'end_delivery_day',
      'delivery_day_2',
      'end_delivery_day_2',
      'delivery_day_3',
      'end_delivery_day_3',
      'shipping_information',
      'restriction',
   ];
}
