<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Commande_ticket;
use App\Models\Price_ticket;

class Ticket extends Model
{
    protected $fillable = [
        'commande_ticket_id',
        'price_ticket_id',
        'type_user',
        'statut',
        'date_start',
        'date_end',
        'code',
        'qr_path'
    ];
    

    public function commande()
    {
        return $this->belongsTo(Commande_ticket::class);
    }

    public function price_ticket()
    {
        return $this->belongsTo(Price_ticket::class);
    }
}
