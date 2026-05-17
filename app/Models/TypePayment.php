<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypePayment extends Model
{
   use HasFactory;

   protected $fillable = [
      'id', 
      'name', 
      'commission',
      'invoice_code',
      'options',
      'active', 
      'created_at', 
      'updated_at'
   ];

}
