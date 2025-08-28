<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commande_ticket;

class ClientController extends Controller
{
    public function createCommandeTickets(Request $rquest)
    {
        $number_residant_adulte       = $request->input('number_residant_adulte', 0);
        $number_residant_enfant       = $request->input('number_residant_enfant', 0);
        $number_non_residant_adulte   = $request->input('number_non_residant_adulte', 0);
        $number_non_residant_enfant   = $request->input('number_non_residant_enfant', 0);
        $mode_entree_id               = $request->input('mode_entree_id');
        $hebergement_id               = $request->input('hebergement_id');
        $number_parking               = $request->input('number_parking', 0);
        $number_sejour                = $request->input('number_sejour', 0);
        $number_chambre_familiale     = $request->input('number_chambre_familiale', 0);
        $number_sejour                = $request->input('number_sejour', 0);
        $number_sejour                = $request->input('number_sejour', 0);
        $number_sejour                = $request->input('number_sejour', 0);
        $number_sejour                = $request->input('number_sejour', 0);
        $number_sejour                = $request->input('number_sejour', 0);

        $user = auth()->user();

        $categories = [
            'residant_adulte' => $request->number_residant_adulte ?? 0,
            'residant_enfant' => $request->number_residant_enfant ?? 0,
            'non_residant_adulte' => $request->number_non_residant_adulte ?? 0,
            'non_residant_enfant' => $request->number_non_residant_enfant ?? 0,
        ];

        $ticketsGenerated = [];

        $commande = Commande_ticket::create([
            'user_id' => $user->id,
            'number_person' => $number_residant_adulte + $number_residant_enfant + $number_non_residant_adulte + $number_non_residant_enfant,

            'number_adulte' => $number_residant_adulte + $number_non_residant_adulte,
            'total_price_adulte' => $request->id,

            'number_enfant' => $number_residant_enfant + $number_non_residant_enfant,
            'total_price_enfant' => $request->id,

            'number_residant_adulte' => $number_residant_adulte,
            'total_price_residant_adulte' => $request->id,

            'number_residant_enfant' => $number_residant_enfant,
            'total_price_residant_enfant' => $request->id,

            'number_non_residant_adulte' => $number_non_residant_adulte,
            'total_price_non_residant_adulte' => $request->id,

            'number_non_residant_enfant' => $number_non_residant_enfant,
            'total_price_non_residant_enfant' => $request->id,

            'number_sejour' => $number_sejour,

            'total_price' => $request->id,
        ]);

        foreach ($categories as $category => $quantity) {
            if ($quantity > 0) {
                for ($i = 0; $i < $quantity; $i++) {
                    $ticket = Ticket::create([
                        'user_id' => $user->id,
                        'category' => $category,
                        'code' => Str::uuid(),
                    ]);
    
                    $qr = QrCode::format('png')->size(300)->generate($ticket->code);
                    $path = storage_path('app/public/tickets/' . $ticket->code . '.png');
                    file_put_contents($path, $qr);
    
                    $ticketsGenerated[] = [
                        'ticket' => $ticket,
                        'qr_path' => $path
                    ];
                }
            }
        }

        return response()->json([
            'message' => 'Tickets générés avec succès',
            'tickets' => $ticketsGenerated
        ]);
        
    }
}
