@extends('layouts.app')

@section('titre', 'Mes réservations')

@section('contenu')
    <h1>Mes réservations</h1>

    <ul class="liste">
        @forelse ($reservations as $reservation)
            <li class="liste__element">
                <span>
                    {{ $reservation->creneau->jour->translatedFormat('l j F Y') }}
                    - {{ $reservation->creneau->debut_court }} - {{ $reservation->creneau->fin_court }}
                </span>

                <form method="POST" action="{{ route('reservations.destroy', $reservation) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bouton bouton--danger">Annuler</button>
                </form>
            </li>
        @empty
            <li class="liste__element">Tu n'as aucune réservation.</li>
        @endforelse
    </ul>

    <p><a href="{{ route('creneaux.index') }}">Retour aux créneaux</a></p>
@endsection