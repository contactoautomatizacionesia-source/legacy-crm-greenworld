<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerShipping extends Model
{
  use HasFactory;

  protected $fillable = [
    'id',
    'customer_id',
    'shipping_first_name',
    'shipping_last_name',
    'shipping_company',
    'shipping_address_1',
    'shipping_city',
    'shipping_state',
    'shipping_postcode',
    'shipping_country',
    'shipping_email',
    'shipping_phone',
    'shipping_nif',
    'shipping_observations'
  ];

  public function orders()
  {
    return $this->hasMany(Order::class, 'customers_shipping_id');
  }
}
