<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Translations extends Model
{
    use HasFactory;

    protected $fillable = [
        'value', 
    ];

    public function producto()
    {
        return $this->belongsTo(Product::class,'for_id', 'sku');
    }
}
