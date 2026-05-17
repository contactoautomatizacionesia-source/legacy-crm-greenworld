<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
  use HasFactory;

  protected $fillable = [
    'id',
    'user_id',
    'status',
    'shipping_method',
    'customer_id',
    'customers_shipping_id',
    'payment',
    'total',
    'delivery_fore_cast',
    'shipping_cost',
    'created_at'
  ];

  public function products()
  {
    return $this->hasMany(ProductOrder::class);
  }
  public function customer()
  {
    return $this->belongsTo(Customer::class, 'customer_id');
  }
  public function user()
  {
    return $this->belongsTo(User::class, 'user_id');
  }
  public function order_status()
  {
    return $this->belongsTo(OrderStatus::class, 'status_id');
  }
}
