<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
   use HasFactory;

   protected $fillable = [
      'id', 
      'active', 
      'company_name', 
      'email', 
      'telephone', 
      'whatsapp', 
      'country', 
      'province', 
      'city', 
      'address', 
      'postal_code', 
      'banking_entity', 
      'account_number', 
      'postal_code', 
      'facebook', 
      'x', 
      'instagram', 
      'linkedin', 
      'youtube', 
      'type_management_stock', 
      'notif_toolbar_status', 
      'notif_toolbar_text', 
      'sales_rules',
      'suscriber_newletter',
      'blog_config',
      'invoice_number',
      'created_at', 
      'updated_at'
   ];

}
