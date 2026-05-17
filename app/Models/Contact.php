<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
   protected $fillable = [
      'id',
      'type_contact',
      'firts_name',
      'last_name',
      'email',
      'telephone',
      'country',
      'state',
      'city', 
      'postal_code',
      'categorie_id',
      'categorie_name',
      'delivery_problem',
      'customer_service',
      'others_service',
      'message',
      'privacy_policy',
      'confirmed',
      'confirmation_code',
      'created_at',
      'updated_at',
   ];

   use HasFactory;
}
