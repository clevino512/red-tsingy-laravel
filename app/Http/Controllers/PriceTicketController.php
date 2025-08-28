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
            'type_user' => 'required|unique:price_tickets,type_user',
            'price'     => 'required|integer|min:0',
        ], [
            'type_user.required' => 'Le champ type_user est obligatoire.',
            'type_user.unique'   => 'Le type_user existe déjà.',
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

    public function update(Request $request, $id)
    {
        $priceTicket = Price_ticket::find($id);

        if (!$priceTicket) {
            return response()->json([
                'success' => false,
                'message' => 'Tarif non trouvé.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'type_user' => 'required|unique:price_tickets,type_user,' . $id,
            'price'     => 'required|integer|min:0',
        ], [
            'type_user.required' => 'Le champ type_user est obligatoire.',
            'type_user.unique'   => 'Le type_user existe déjà.',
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

        $priceTicket->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tarif mis à jour avec succès',
            'data'    => $priceTicket,
        ]);
    }

    public function destroy($id)
    {
        $priceTicket = Price_ticket::find($id);

        if (!$priceTicket) {
            return response()->json([
                'success' => false,
                'message' => 'Tarif non trouvé.',
            ], 404);
        }

        $priceTicket->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tarif supprimé avec succès.',
        ]);
    }


}
