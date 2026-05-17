<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    use HasFactory;

    protected $fillable = [
      'id', 
      'name', 
      'slug', 
      'attribute_type', 
      'categories_filter', 
      'attribute_values_order', 
      'search',
    ];
    public function attribute_values()
    {
        return $this->hasMany(AttributeValue::class);
    }
}
