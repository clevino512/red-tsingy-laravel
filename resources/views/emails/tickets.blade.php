<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Vos tickets</title>
</head>
<body>
    <h2>Bonjour {{ Auth::user()->name }},</h2>
    <p>Voici vos tickets pour votre commande :</p>
    <ul>
        @foreach($tickets as $ticket)
            <li>
                Ticket : {{ $ticket->type_user }} | Code : {{ $ticket->code }} | Valide du {{ $ticket->date_start }} au {{ $ticket->date_end }}
            </li>
        @endforeach
    </ul>
    <p>Vous trouverez vos QR Codes en pièces jointes.</p>
</body>
</html>
