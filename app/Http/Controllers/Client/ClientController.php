<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Commande_ticket;
use App\Models\Price_ticket;
use App\Models\Ticket;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\TicketsMail;

class ClientController extends Controller
{
    public function createCommandeTickets(Request $request)
    {
        $user = auth()->user();

        $ticketsToCreate = [
            'resident_adulte'      => (int)$request->input('number_resident_adulte', 0),
            'non_resident_adulte'  => (int)$request->input('number_non_resident_adulte', 0),
            'resident_enfant'      => (int)$request->input('number_resident_enfant', 0),
            'non_resident_enfant'  => (int)$request->input('number_non_resident_enfant', 0),
        ];

        $number_sejour = (int)$request->input('number_sejour', 0);

        // Générer numéro commande unique
        $lastId = Commande_ticket::max('id') ?? 0;
        $numeroCommande = 'CMD' . ($lastId + 1);

        $commande = Commande_ticket::create([
            'user_id'        => $user->id,
            'number_sejour'  => $number_sejour,
            'numero_commande'=> $numeroCommande,
        ]);

        $prices = Price_ticket::all()->keyBy('type_user');
        $ticketsGenerated = [];

        foreach ($ticketsToCreate as $type => $quantity) {
            if ($quantity > 0 && isset($prices[$type])) {
                for ($i = 0; $i < $quantity; $i++) {
                    $uniqueCode = (string) Str::uuid();

                    $ticket = Ticket::create([
                        'commande_ticket_id' => $commande->id,
                        'price_ticket_id'    => $prices[$type]->id,
                        'type_user'          => $type,
                        'statut'             => 'Non accès',
                        'date_start'         => now(),
                        'date_end'           => now()->addDay(),
                        'code'               => $uniqueCode,
                    ]);

                    // Utiliser GD backend au lieu d’Imagick
                    $qrImage = QrCode::format('png')
                        ->size(300)
                        ->errorCorrection('H')
                        ->generate($ticket->code);

                    // Sauvegarde du QR code dans storage/app/public/tickets
                    $filePath = 'tickets/' . $ticket->code . '.png';
                    Storage::disk('public')->put($filePath, $qrImage);

                    // Enregistrer chemin relatif en BDD
                    $ticket->update(['qr_path' => $filePath]);

                    $ticketsGenerated[] = $ticket;
                }
            }
        }

        // Envoi email avec tickets si générés
        if (!empty($ticketsGenerated)) {
            Mail::to($user->email)->send(new TicketsMail($ticketsGenerated));
        } else {
            return response()->json([
                'message' => 'Aucun ticket généré',
                'prices'  => $prices,
            ], 400);
        }

        return response()->json([
            'message'  => 'Tickets générés avec succès ✅',
            'commande' => $commande,
            'tickets'  => $ticketsGenerated
        ]);
    }

    public function verifyTicket(Request $request)
    {
        $ticket = Ticket::where('code', $request->code)->first();

        if (!$ticket) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Ticket invalide ❌'
            ], 404);
        }

        if (now()->lt($ticket->date_start) || now()->gt($ticket->date_end)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Ticket expiré ❌'
            ], 403);
        }

        if ($ticket->statut === 'Accès') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Ticket déjà utilisé ❌'
            ], 403);
        }

        $ticket->update(['statut' => 'Accès']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Ticket valide ✅ Bienvenue !',
            'ticket'  => $ticket
        ]);
    }
}
