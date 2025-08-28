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
            'hebergement' => 'required|unique:hebergements,hebergement',
            'price'       => 'required|integer|min:0',
        ], [
            'hebergement.required' => 'Le champ hebergement est obligatoire.',
            'type_user.unique'   => 'Hebergement existe déjà.',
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

    public function update(Request $request, $id)
    {
        $hebergement = Hebergement::find($id);

        if (!$hebergement) {
            return response()->json([
                'success' => false,
                'message' => 'Hébergement non trouvé.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'hebergement' => 'required|unique:hebergements,hebergement,' . $id,
            'price'       => 'required|integer|min:0',
        ], [
            'hebergement.required' => 'Le champ hebergement est obligatoire.',
            'type_user.unique'   => 'Hebergement existe déjà.',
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

        $hebergement->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Hébergement mis à jour avec succès',
            'data'    => $hebergement,
        ]);
    }

    public function destroy($id)
    {
        $hebergement = Hebergement::find($id);

        if (!$hebergement) {
            return response()->json([
                'success' => false,
                'message' => 'Hébergement non trouvé.',
            ], 404);
        }

        $hebergement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Hébergement supprimé avec succès.',
        ]);
    }
}
