<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $table = 'pages';

    protected $fillable = [
        'id', 
        'title', 
        'url', 
        'published', 
        'position', 
        'location', 
        'body', 
        'created_at', 
        'updated_at' 
    ];
}
