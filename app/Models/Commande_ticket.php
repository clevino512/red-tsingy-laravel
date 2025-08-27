<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Commande_ticket extends Model
{
    protected $fillable = [
        'user_id',
        'mode_entree_id',
        'numero_commande',
        'type_person',
        'number_adulte',
        'number_enfant',
        'number_person',
        'total_price_adulte',
        'total_price_enfant',
        'total_price',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
