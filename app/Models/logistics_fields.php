<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class logistics_fields extends Model
{
    use HasFactory;

    protected $fillable = [
        'data', 
    ];

    protected $casts = [
        "data" => "array",
    ];
}
