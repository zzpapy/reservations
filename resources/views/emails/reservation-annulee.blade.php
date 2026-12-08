<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Réservation annulée</title>
</head>
<body>
    <p>Bonjour {{ $reservation->user->name }},</p>

    <p>
        Votre réservation du
        <strong>{{ $reservation->creneau->jour->translatedFormat('l j F Y') }}</strong>
        de {{ $reservation->creneau->debut_court }} à {{ $reservation->creneau->fin_court }}
        a été annulée par un administrateur.
    </p>

    @if ($motif)
        <p>Motif : {{ $motif }}</p>
    @endif

    <p>Vous pouvez réserver un autre créneau sur {{ config('app.url') }}.</p>

    <p>À bientôt,<br>L'équipe Réservations</p>
</body>
</html>
