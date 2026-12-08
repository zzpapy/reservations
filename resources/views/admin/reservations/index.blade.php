@extends('layouts.app')

@section('titre', 'Administration des réservations')

@section('contenu')
    <h1>Réservations de tous les utilisateurs</h1>

    @if ($reservations->isEmpty())
        <p>Aucune réservation pour le moment.</p>
    @else
        <ul class="liste">
            @foreach ($reservations as $reservation)
                <li class="liste__element">
                    <span>
                        {{ $reservation->creneau->jour->translatedFormat('l j F Y') }}
                        - {{ $reservation->creneau->debut_court }} - {{ $reservation->creneau->fin_court }}
                        : {{ $reservation->user->name }} ({{ $reservation->user->email }})
                    </span>

                    <form method="POST" action="{{ route('admin.reservations.destroy', $reservation) }}">
                        @csrf
                        @method('DELETE')
                        <input type="text" name="motif" maxlength="255" placeholder="Motif (facultatif), ex. : salle indisponible">
                        <button type="submit" class="bouton bouton--danger">Annuler</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
