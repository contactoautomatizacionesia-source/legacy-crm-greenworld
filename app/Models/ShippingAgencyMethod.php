<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingAgencyMethod extends Model
{
    use HasFactory;

    protected $table = 'shipping_agency_methods';

    protected $fillable = [
        'title',
        'is_enabled',
    ];
}
