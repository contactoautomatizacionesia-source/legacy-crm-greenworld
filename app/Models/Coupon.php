<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
   use HasFactory;

   protected $fillable = [
      'id',
      'code',
      'name',
      'discount_type',
      'global_use',
      'amount',
      'individual_use',
      'exclude_sale_items',
      'minimum_amount',
      'end_date',
      'estado',
      'created_at',
      'updated_at',
   ];
}
