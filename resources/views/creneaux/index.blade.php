@extends('layouts.app')

@section('titre', 'Créneaux disponibles')

@section('contenu')
    <h1>Créneaux disponibles</h1>

    @error('creneau')
        <p class="message message--erreur">{{ $message }}</p>
    @enderror

    <ul class="liste">
        @forelse ($creneaux as $creneau)
            <li class="liste__element">
                <span>
                    {{ $creneau->jour->translatedFormat('l j F Y') }}
                    - {{ $creneau->debut_court }} - {{ $creneau->fin_court }}
                </span>

                @if ($creneau->reservation)
                    @if (auth()->check() && $creneau->reservation->user_id == auth()->id())
                        <form method="POST" action="{{ route('reservations.destroy', $creneau->reservation) }}">
                            @csrf
                            @method('DELETE')
                            <span class="etat etat--moi">Réservé par vous</span>
                            <button type="submit" class="bouton bouton--danger">Annuler</button>
                        </form>
                    @else
                        <span class="etat">Réservé</span>
                    @endif
                @else
                    @auth
                        <form method="POST" action="{{ route('reservations.store', $creneau) }}">
                            @csrf
                            <button type="submit" class="bouton">Réserver</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">Connecte-toi pour réserver</a>
                    @endauth
                @endif
            </li>
        @empty
            <li class="liste__element">Aucun créneau pour le moment.</li>
        @endforelse
    </ul>
@endsection
