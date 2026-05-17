<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OptionsHome extends Model
{
   use HasFactory;

   protected $fillable = [
      'id', 
      'type',
      'title', 
      'products', 
      'images', 
      'created_at', 
      'updated_at'
   ];
}
