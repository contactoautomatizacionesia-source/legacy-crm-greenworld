<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingPromotion extends Model
{
   protected $fillable = [
      'id', 
      'subject', 
      'template',    
      'promotion_code', 
      'border_color',
      'flash_products',
      'font_color_product',
      'button_color_product',
      'articles_blog', 
      'scheduled_date', 
      'selections', 
      'allow_professionals', 
      'belong_groups', 
      'bought_clients', 
      'not_bought_clients', 
      'allow_no_purchase',
      'date_brevo',
      'status_brevo',
      'created_at',
      'updated_at'
   ];

   use HasFactory;
}
