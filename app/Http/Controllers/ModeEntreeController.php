<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Mode_entree;

class ModeEntreeController extends Controller
{
    public function index()
    {
        return response()->json(Mode_entree::all());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'price' => 'required|integer|min:0',
        ], [
            'name.required' => 'Le champ name est obligatoire.',
            'name.string'   => 'Le champ name doit être une chaîne de caractères.',
            'name.max'      => 'Le champ name ne doit pas dépasser 255 caractères.',
            'price.required'=> 'Le champ price est obligatoire.',
            'price.integer' => 'Le champ price doit être un entier.',
            'price.min'     => 'Le champ price doit être supérieur ou égal à 0.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $modeEntree = Mode_entree::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Mode entrée créé avec succès',
            'data'    => $modeEntree,
        ]);
    }
}
