<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commande_ticket;

class ClientController extends Controller
{
    public function createCommandeTickets(Request $rquest)
    {
        $number_resident_adulte = $request->input('number_resident_adulte', 0);
        $number_non_resident_adulte = $request->input('number_non_resident_adulte', 0);
        $number_resident_adulte = $request->input('number_resident_adulte', 0);
        $number_non_resident_enfant = $request->input('number_non_resident_enfant', 0);

        $vehicule = $request->input('vehicule', 0);
        $number_vehicule = $request->input('number_vehicule', 0);
        
        $hebergement = $request->input('hebergement', 0);
        $number_sejour = $request->input('number_sejour', 0);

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
            'number_sejour' => $number_sejour,
        ]);

        if ($commande) {
            Commande_ticket::update([
                'user_id' => $user->id,
                'number_sejour' => $number_sejour,
            ]);
        }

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
