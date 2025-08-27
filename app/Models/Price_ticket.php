<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Price_ticket extends Model
{
    protected $fillable = [
        'type_user',
        'price',
    ];
}
