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

    $prices = Price_ticket::all()->keyBy('type_user');
    $ticketsGenerated = [];

    // Map des libellés à afficher
    $labels = [
        'resident_adulte'     => "RESIDANT ADULTE",
        'non_resident_adulte' => "NON RESIDENT ADULTE",
        'resident_enfant'     => "RESIDENT ENFANT",
        'non_resident_enfant' => "NON RESIDENT ENFANT",
    ];
    
    foreach ($ticketsToCreate as $type => $quantity) {
        if ($quantity > 0 && isset($prices[$type])) {
            
            for ($i = 0; $i < $quantity; $i++) {
                $uniqueCode = (string) Str::uuid();

                $dateStart = $request->input('dateEntree') 
                ? \Carbon\Carbon::parse($request->input('dateEntree')) 
                : now();
                
                $dateEnd = $request->input('dateExpiration') 
                ? \Carbon\Carbon::parse($request->input('dateExpiration')) 
                : now()->addDay();
                
                $ticket = Ticket::create([
                    'commande_ticket_id' => $commande->id,
                    'price_ticket_id'    => $prices[$type]->id,
                    'type_user'          => $type,
                    'statut'             => 'Non accès',
                    'date_start'         => $dateStart,
                    'date_end'           => $dateEnd,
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

                    // Ajouter textes
                    $font = public_path('fonts/arial.ttf'); // police custom
                    $label = $labels[$type] ?? "Ticket";

                    if (file_exists($font)) {
                        // Titre principal (TSINGY ROUGE en haut centre)
                        $titleBox = imagettfbbox(50, 0, $font, "TSINGY ROUGE");
                        $titleWidth = $titleBox[2] - $titleBox[0];
                        $titleX = ($width - $titleWidth) / 2;
                        imagettftext($background, 50, 0, $titleX, 100, $white, $font, "TSINGY ROUGE");

                        // Libellé type (à gauche sous le titre)
                        imagettftext($background, 30, 0, 50, 180, $white, $font, $label);

                        // Dates (en bas à gauche)
                        $dateText = "Valide du " . $ticket->date_start->format('d/m/Y') . 
                                    " au " . $ticket->date_end->format('d/m/Y');
                        imagettftext($background, 20, 0, 50, $height - 50, $white, $font, $dateText);
                    } else {
                        // fallback si pas de TTF
                        imagestring($background, 5, 300, 50, "TSINGY ROUGE", $white);
                        imagestring($background, 4, 50, 150, $label, $white);
                        imagestring($background, 3, 50, $height - 50, 
                            "Du " . $ticket->date_start->format('d/m/Y') . " au " . $ticket->date_end->format('d/m/Y'), 
                            $white
                        );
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
