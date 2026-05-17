<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotifysType extends Model
{
   use HasFactory;

   protected $fillable = [
      'id', 
      'code', 
      'name',
      'template',
      'coupons',
      'from',
      'body',
      'created_at',
      'updated_at'
   ];
    
}
