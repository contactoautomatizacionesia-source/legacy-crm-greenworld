<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class logistics extends Model
{
    use HasFactory;

    protected $fillable = [
        'conection_name', 
    ];
}
