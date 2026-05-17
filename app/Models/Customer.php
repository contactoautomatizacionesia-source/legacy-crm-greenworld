<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_id',
        'billing_email',
        'billing_first_name',
        'billing_last_name',
        'billing_postcode',
        'billing_address_1',
        'billing_email',
        'billing_city',
        'billing_state',
        'billing_phone',
        'billing_company',
        'billing_nif',
        'billing_observations',
    ];
    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }
}
