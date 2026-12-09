Bonjour {!! $reservation->user->name !!},

Votre réservation du {!! $reservation->creneau->jour->translatedFormat('l j F Y') !!} de {!! $reservation->creneau->debut_court !!} à {!! $reservation->creneau->fin_court !!} a été annulée par un administrateur.
@if ($motif)

Motif : {!! $motif !!}
@endif

Vous pouvez réserver un autre créneau sur {{ config('app.url') }}.

À bientôt,
L'équipe Réservations
