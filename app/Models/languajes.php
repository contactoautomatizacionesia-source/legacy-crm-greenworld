<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class languajes extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'code', 
        'icon'
    ];
}