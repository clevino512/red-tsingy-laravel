<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hebergement;
use Illuminate\Support\Facades\Validator;

class HebergementController extends Controller
{
    
    public function index()
    {
        return response()->json(Hebergement::all());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hebergement' => 'required|in:Familiale,Simple,Double',
            'price'       => 'required|integer|min:0',
        ], [
            'hebergement.required' => 'Le champ hebergement est obligatoire.',
            'hebergement.in'       => 'Le champ hebergement doit être Familiale, Simple ou Double.',
            'price.required'       => 'Le champ price est obligatoire.',
            'price.integer'        => 'Le champ price doit être un nombre entier.',
            'price.min'            => 'Le champ price doit être supérieur ou égal à 0.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $hebergement = Hebergement::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Hébergement créé avec succès',
            'data'    => $hebergement,
        ]);
    }
}
