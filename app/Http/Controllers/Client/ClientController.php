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
    
    if (!$user) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Utilisateur non authentifié ❌'
        ], 401);
    }

    // Validation basique
    $validator = \Validator::make($request->all(), [
        'vehicule'       => 'nullable|string',
        'vehiculeCount'  => 'nullable|integer|min:0',
        'hebergement'    => 'nullable|string',
        'prixTotal'      => 'required|numeric|min:0',
        'dateEntree'     => 'required|date',
        'dateExpiration' => 'required|date|after_or_equal:dateEntree',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Données invalides ❌',
            'errors'  => $validator->errors()
        ], 422);
    }
    
    $ticketsToCreate = [
        'resident_adulte'      => (int)$request->input('number_resident_adulte', 0),
        'non_resident_adulte'  => (int)$request->input('number_non_resident_adulte', 0),
        'resident_enfant'      => (int)$request->input('number_resident_enfant', 0),
        'non_resident_enfant'  => (int)$request->input('number_non_resident_enfant', 0),
    ];

    // Vérifier si au moins un ticket est demandé
    if (array_sum($ticketsToCreate) === 0) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Aucun ticket demandé ❌'
        ], 400);
    }

    // Générer numéro commande unique
    $lastId = Commande_ticket::max('id') ?? 0;
    $numeroCommande = 'CMD' . ($lastId + 1);

    try {
        $commande = Commande_ticket::create([
            'user_id'        => $user->id,
            'vehicule'       => $request->input('vehicule', ''),
            'vehiculeCount'  => $request->input('vehiculeCount', 0),
            'hebergement'    => $request->input('hebergement', ''),
            'prixTotal'      => $request->input('prixTotal', 0),
            'numero_commande'=> $numeroCommande,
        
            'number_resident_adulte'     => $request->input('number_resident_adulte', 0),
            'number_resident_enfant'     => $request->input('number_resident_enfant', 0),
            'number_non_resident_adulte' => $request->input('number_non_resident_adulte', 0),
            'number_non_resident_enfant' => $request->input('number_non_resident_enfant', 0),
        
            'dateEntree'     => $request->input('dateEntree'),
            'dateExpiration' => $request->input('dateExpiration'),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Erreur lors de la création de la commande ❌',
            'error'   => $e->getMessage()
        ], 500);
    }

    $prices = Price_ticket::all()->keyBy('type_user');
    $ticketsGenerated = [];

    // ⚠️ si les prix ne couvrent pas tous les types demandés
    foreach ($ticketsToCreate as $type => $quantity) {
        if ($quantity > 0 && !isset($prices[$type])) {
            return response()->json([
                'status'  => 'error',
                'message' => "Aucun tarif trouvé pour le type : $type ❌"
            ], 400);
        }
    }

    // ... (ton code existant de génération de tickets + QRCode) ...

    if (empty($ticketsGenerated)) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Échec : aucun ticket généré ❌'
        ], 500);
    }

    // Envoi email
    try {
        Mail::to($user->email)->send(new TicketsMail($ticketsGenerated));
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'warning',
            'message' => 'Tickets créés ✅ mais erreur lors de l’envoi de l’email 📧',
            'error'   => $e->getMessage(),
            'commande'=> $commande,
            'tickets' => $ticketsGenerated
        ], 200);
    }

    return response()->json([
        'status'   => 'success',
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
