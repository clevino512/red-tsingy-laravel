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

        // Validation
        $validator = \Validator::make($request->all(), [
            'vehicule'       => 'nullable|string',
            'vehiculeCount'  => 'nullable|integer|min:0',
            'hebergement'    => 'nullable|string',
            'prixTotal'      => 'required|numeric|min:0',
            'dateEntree'     => 'required|date',
            'dateExpiration' => 'required|date|after_or_equal:dateEntree',
            'number_resident_adulte'      => 'nullable|integer|min:0',
            'number_resident_enfant'      => 'nullable|integer|min:0',
            'number_non_resident_adulte'  => 'nullable|integer|min:0',
            'number_non_resident_enfant'  => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Données invalides ❌',
                'errors'  => $validator->errors()
            ], 422);
        }

        $ticketsToCreate = [
            'resident_adulte'      => (int)($request->input('number_resident_adulte')),
            'non_resident_adulte'  => (int)($request->input('number_non_resident_adulte')),
            'resident_enfant'      => (int)($request->input('number_resident_enfant')),
            'non_resident_enfant'  => (int)($request->input('number_non_resident_enfant')),
        ];

        return response()->json([
            'status' => 'success',
            'ticketsToCreate' => $ticketsToCreate
        ]);

        if (array_sum($ticketsToCreate) === 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Aucun ticket demandé ❌',
            ], 400);
        }

        // Numéro de commande unique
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
                'number_resident_adulte'     => $ticketsToCreate['resident_adulte'],
                'number_resident_enfant'     => $ticketsToCreate['resident_enfant'],
                'number_non_resident_adulte' => $ticketsToCreate['non_resident_adulte'],
                'number_non_resident_enfant' => $ticketsToCreate['non_resident_enfant'],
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

        $labels = [
            'resident_adulte'     => "Résidant Adulte",
            'non_resident_adulte' => "Non Résidant Adulte",
            'resident_enfant'     => "Résidant Enfant",
            'non_resident_enfant' => "Non Résidant Enfant",
        ];

        foreach ($ticketsToCreate as $type => $quantity) {
            if ($quantity <= 0) continue;

            if (!isset($prices[$type])) {
                return response()->json([
                    'status'  => 'error',
                    'message' => "Aucun tarif trouvé pour le type : $type ❌"
                ], 400);
            }

            $price = $prices[$type]->price ?? 0;

            for ($i = 0; $i < $quantity; $i++) {
                $ticketCode = (string) Str::uuid();

                $ticket = Ticket::create([
                    'commande_ticket_id' => $commande->id,
                    'type_user'         => $type,
                    'prix'              => $price,
                    'code'              => $ticketCode,
                    'date_start'        => $commande->dateEntree,
                    'date_end'          => $commande->dateExpiration,
                    'statut'            => 'Non accès'
                ]);

                try {
                    // QR code
                    $qrImage = QrCode::format('png')->size(300)->errorCorrection('H')->generate($ticketCode);
                    $qrGd = imagecreatefromstring($qrImage);

                    // Image décorée
                    $width = 800; $height = 600;
                    $background = imagecreatetruecolor($width, $height);
                    for ($y = 0; $y < $height; $y++) {
                        $ratio = $y / $height;
                        $r = (int)((1 - $ratio) * 220 + $ratio * 255);
                        $g = (int)((1 - $ratio) * 20  + $ratio * 140);
                        $b = (int)((1 - $ratio) * 60  + $ratio * 0);
                        $color = imagecolorallocate($background, $r, $g, $b);
                        imageline($background, 0, $y, $width, $y, $color);
                    }

                    $white = imagecolorallocate($background, 255, 255, 255);
                    $font = public_path('fonts/arial.ttf');
                    $labelText = $labels[$type] ?? "Ticket";

                    if (file_exists($font)) {
                        $titleBox = imagettfbbox(50, 0, $font, "TSINGY ROUGE");
                        $titleWidth = $titleBox[2] - $titleBox[0];
                        $titleX = ($width - $titleWidth) / 2;
                        imagettftext($background, 50, 0, $titleX, 100, $white, $font, "TSINGY ROUGE");
                        imagettftext($background, 30, 0, 50, 180, $white, $font, $labelText);
                        $dateText = "Valide du " . date('d/m/Y', strtotime($ticket->date_start)) .
                                    " au " . date('d/m/Y', strtotime($ticket->date_end));
                        imagettftext($background, 20, 0, 50, $height - 50, $white, $font, $dateText);
                    } else {
                        imagestring($background, 5, 300, 50, "TSINGY ROUGE", $white);
                        imagestring($background, 4, 50, 150, $labelText, $white);
                        imagestring($background, 3, 50, $height - 50,
                            "Du " . date('d/m/Y', strtotime($ticket->date_start)) .
                            " au " . date('d/m/Y', strtotime($ticket->date_end)),
                            $white
                        );
                    }

                    $qrWidth  = imagesx($qrGd);
                    $qrHeight = imagesy($qrGd);
                    imagecopy($background, $qrGd, $width - $qrWidth - 20, $height - $qrHeight - 20, 0, 0, $qrWidth, $qrHeight);

                    $filePath = 'tickets/' . $ticketCode . '.png';
                    ob_start();
                    imagepng($background);
                    $finalImage = ob_get_clean();
                    Storage::disk('public')->put($filePath, $finalImage);

                    imagedestroy($background);
                    imagedestroy($qrGd);

                    $ticket->update(['qr_code' => $filePath]);
                } catch (\Exception $e) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Erreur lors de la génération du ticket décoré ❌',
                        'error'   => $e->getMessage()
                    ], 500);
                }

                $ticketsGenerated[] = $ticket;
            }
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
