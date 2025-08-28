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
            'message' => 'Utilisateur non authentifié'
        ], 401);
    }
    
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

                try {
                    // Générer QR code brut
                    $qrImage = QrCode::format('png')
                        ->size(300)
                        ->errorCorrection('H')
                        ->generate($ticket->code);

                    // Charger QR code en mémoire
                    $qrGd = imagecreatefromstring($qrImage);

                    // Créer une image de fond décorée
                    $width = 800;
                    $height = 600;
                    $background = imagecreatetruecolor($width, $height);

                    // Couleurs de base
                    $white  = imagecolorallocate($background, 255, 255, 255);

                    // Dégradé rouge -> orange
                    for ($y = 0; $y < $height; $y++) {
                        $ratio = $y / $height;
                        $r = (int)((1 - $ratio) * 220 + $ratio * 255);
                        $g = (int)((1 - $ratio) * 20  + $ratio * 140);
                        $b = (int)((1 - $ratio) * 60  + $ratio * 0);
                        $color = imagecolorallocate($background, $r, $g, $b);
                        imageline($background, 0, $y, $width, $y, $color);
                    }

                    // Ajouter texte "TSINGY ROUGE"
                    $font = public_path('fonts/arial.ttf'); // mets un .ttf ici
                    if (file_exists($font)) {
                        imagettftext($background, 40, 0, 50, 100, $white, $font, "TSINGY ROUGE");
                    } else {
                        // fallback texte basique
                        imagestring($background, 5, 50, 50, "TSINGY ROUGE", $white);
                    }

                    // Positionner QR Code en bas à droite
                    $qrWidth  = imagesx($qrGd);
                    $qrHeight = imagesy($qrGd);
                    $dstX = $width - $qrWidth - 20;
                    $dstY = $height - $qrHeight - 20;
                    imagecopy($background, $qrGd, $dstX, $dstY, 0, 0, $qrWidth, $qrHeight);

                    // Sauvegarde finale
                    $filePath = 'tickets/' . $ticket->code . '.png';
                    ob_start();
                    imagepng($background);
                    $finalImage = ob_get_clean();
                    Storage::disk('public')->put($filePath, $finalImage);

                    // Nettoyage mémoire
                    imagedestroy($background);
                    imagedestroy($qrGd);

                    // Sauvegarde chemin en BDD
                    $ticket->update(['qr_path' => $filePath]);

                } catch (\Exception $e) {
                    return response()->json([
                        'message' => 'Erreur lors de la génération du ticket décoré',
                        'error' => $e->getMessage()
                    ], 500);
                }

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
