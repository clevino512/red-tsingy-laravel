<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Ticket;

class Commande_ticket extends Model
{
    protected $fillable = [
        'user_id',
        'numero_commande',
        'vehicule',
        'vehiculeCount',
        'hebergement',
        'prixTotal',
        'dateEntree',
        'dateExpiration',
        'number_resident_adulte',
        'number_resident_enfant',
        'number_non_resident_adulte',
        'number_non_resident_enfant',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
