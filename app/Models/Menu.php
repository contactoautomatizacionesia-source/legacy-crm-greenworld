<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'type',
        'url',
        'name',
        'group',
        'order',
        'publish',
        'readonly',
        'created_at',
        'updated_at',
    ];
}
