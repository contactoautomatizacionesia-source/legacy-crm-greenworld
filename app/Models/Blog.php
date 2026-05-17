<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
   use HasFactory;

   protected $fillable = [
      'id',
      'name',
      'slug',
      'categories_id',
      'description',
      'short_description',
      'image',
      'publish'
   ];
   
}
