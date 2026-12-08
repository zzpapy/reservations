@extends('layouts.app')

@section('titre', 'Admin - Créneaux')

@section('contenu')
    <h1>Administration des créneaux</h1>

    @error('creneau')
        <p class="message message--erreur">{{ $message }}</p>
    @enderror

    <form class="formulaire" method="POST" action="{{ route('admin.creneaux.store') }}">
        @csrf

        <div class="champ">
            <label for="jour">Jour</label>
            <input type="date" id="jour" name="jour" value="{{ old('jour') }}">
            @error('jour')
                <p class="champ__erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="debut">Début</label>
            <input type="time" id="debut" name="debut" value="{{ old('debut') }}">
            @error('debut')
                <p class="champ__erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="fin">Fin</label>
            <input type="time" id="fin" name="fin" value="{{ old('fin') }}">
            @error('fin')
                <p class="champ__erreur">{{ $message }}</p>
            @enderror
        </div>

        <button class="bouton" type="submit">Créer le créneau</button>
    </form>

    <h2>Tous les créneaux</h2>

    <ul class="liste">
        @forelse ($creneaux as $creneau)
            <li class="liste__element">
                <span>
                    {{ $creneau->jour->translatedFormat('l j F Y') }} - {{ $creneau->debutCourt }} - {{ $creneau->finCourt }}
                </span>

                @if ($creneau->reservation)
                    <span class="etat">Réservé par {{ $creneau->reservation->user->name }}</span>
                @else
                    <form method="POST" action="{{ route('admin.creneaux.destroy', $creneau) }}">
                        @csrf
                        @method('DELETE')
                        <button class="bouton bouton--danger" type="submit">Supprimer</button>
                    </form>
                @endif
            </li>
        @empty
            <li class="liste__element">Aucun créneau.</li>
        @endforelse
    </ul>
@endsection
