<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ticket;

class Price_ticket extends Model
{
    protected $fillable = [
        'type_user',
        'price',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
