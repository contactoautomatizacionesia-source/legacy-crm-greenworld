<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShippingSede extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'shipping_sedes';

    protected $fillable = [
        'provider_name',
        'pickup_address',
        'pickup_city',
        'pickup_province',
        'postal_code',
        'country',
        'phone'
    ];
}
