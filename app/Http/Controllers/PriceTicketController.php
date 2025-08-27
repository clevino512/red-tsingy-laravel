<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Price_ticket;
use Illuminate\Support\Facades\Validator;

class PriceTicketController extends Controller
{
    public function index()
    {
        return response()->json(Price_ticket::all());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_user' => 'required|in:resident_adulte,resident_enfant,non_resident_adulte,non_resident_enfant',
            'price'     => 'required|integer|min:0',
        ], [
            'type_user.required' => 'Le champ type_user est obligatoire.',
            'type_user.in'       => 'Le type_user doit être l\'une des valeurs suivantes : resident_adulte, resident_enfant, non_resident_adulte, non_resident_enfant.',
            'price.required'     => 'Le champ price est obligatoire.',
            'price.integer'      => 'Le champ price doit être un nombre entier.',
            'price.min'          => 'Le champ price doit être supérieur ou égal à 0.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $priceTicket = Price_ticket::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tarif créé avec succès',
            'data'    => $priceTicket,
        ]);
    }
}
