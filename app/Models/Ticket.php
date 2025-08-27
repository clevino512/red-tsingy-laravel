<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'commande_ticket_id',
        'price_ticket_id',
        'type_user',
        'date_start',
        'date_end',
    ];
}
