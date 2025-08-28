<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Mode_entree;
use App\Models\Hebergement;

class Commande_ticket extends Model
{
    protected $fillable = [
        'user_id',
        'mode_entree_id',
        'numero_commande',
        'number_person',
        'number_adulte',
        'total_price_adulte',
        'number_enfant',
        'total_price_enfant',
        'number_residant_adulte',
        'total_price_residant_adulte',
        'number_residant_enfant',
        'total_price_residant_enfant',
        'number_non_residant_adulte',
        'total_price_non_residant_adulte',
        'number_non_residant_enfant',
        'total_price_non_residant_enfant',
        'number_parking',
        'total_price_parking',
        'number_sejour',
        'total_price_hebergement',
        'total_price',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function mode_entrees()
    {
        return $this->hasMany(Mode_entree::class);
    }

    public function hebergements()
    {
        return $this->hasMany(Hebergement::class);
    }
}
