<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogSlider extends Model
{

    protected $fillable = [
        'name',
        'image',
        'categories_id',
    ];

    use HasFactory;
}
