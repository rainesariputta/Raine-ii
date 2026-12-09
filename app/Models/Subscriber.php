<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'city', 'favorite_doll', 'message', 'status', 'payment_method'];
}
