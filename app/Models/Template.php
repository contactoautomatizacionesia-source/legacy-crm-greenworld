<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
   use HasFactory;

   protected $fillable = [
      'id',
      'type', 
      'name', 
      'route', 
      'file',
      'created_at',
      'updated_at' 
   ];

}
