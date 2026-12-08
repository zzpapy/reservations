@extends('layouts.app')

@section('titre', 'Inscription')

@section('contenu')
    <h1>Inscription</h1>

    <form method="POST" action="{{ route('register') }}" class="formulaire">
        @csrf

        <div class="champ">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Ex : Marie Dupont">
            @error('name')
                <p class="champ__erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Ex : marie@exemple.fr">
            @error('email')
                <p class="champ__erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="8 caractères minimum">
            @error('password')
                <p class="champ__erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="password_confirmation">Confirmation du mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Retape le mot de passe">
        </div>

        <button type="submit" class="bouton">Créer mon compte</button>
    </form>

    <p><a href="{{ route('login') }}">Déjà un compte ? Se connecter</a></p>
@endsection