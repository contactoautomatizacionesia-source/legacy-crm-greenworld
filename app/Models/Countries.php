<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Countries extends Model
{
   use HasFactory;

   protected $fillable = [
      'id',      
      'code',
      'name',
      'icon',
      'view_menu', 
      'create_at',
      'update_at'
   ];
}
