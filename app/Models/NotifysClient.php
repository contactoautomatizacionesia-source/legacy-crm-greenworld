<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotifysClient extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'type_notify_id', 
        'sender',
        'for',
        'with_copy',
        'affair',
        'body',
        'status',
        'created_at'
    ];

}
