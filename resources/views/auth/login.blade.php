@extends('layouts.app')

@section('titre', 'Connexion')

@section('contenu')
    <h1>Connexion</h1>

    <form method="POST" action="{{ route('login') }}" class="formulaire">
        @csrf

        <div class="champ">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Ex : marie@exemple.fr">
            @error('email')
                <p class="champ__erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="Ton mot de passe">
            @error('password')
                <p class="champ__erreur">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bouton">Se connecter</button>
    </form>

    <p><a href="{{ route('register') }}">Pas encore de compte ? S'inscrire</a></p>
@endsection