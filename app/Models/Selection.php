<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Selection extends Model
{
   use HasFactory;

   protected $fillable = [
      'id',
      'title',
      'description',
      'url',
      'url_text',
      'products',
      'images',
      'created_at',
      'updated_at'
   ];
}
