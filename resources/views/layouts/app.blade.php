<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') - Réservations</title>


    <link rel="icon" type="image/x-icon" href="/favicon.ico" />


    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="entete">
        <a class="entete__titre" href="{{ route('creneaux.index') }}">Réservations</a>

        <nav class="entete__nav">
            @auth
                <span class="entete__utilisateur">{{ auth()->user()->name }}</span>
                <a class="entete__lien" href="{{ route('reservations.index') }}">Mes réservations</a>

                @if (auth()->user()->is_admin)
                    <a class="entete__lien" href="{{ route('admin.creneaux.index') }}">Admin</a>
                    <a class="entete__lien" href="{{ route('admin.reservations.index') }}">Admin réservations</a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bouton bouton--secondaire">Se déconnecter</button>
                </form>
            @endauth

            @guest
                <a class="entete__lien" href="{{ route('login') }}">Se connecter</a>
                <a class="entete__lien" href="{{ route('register') }}">S'inscrire</a>
            @endguest
        </nav>
    </header>

    <main class="contenu">
        @if (session('succes'))
            <p class="message message--succes">{{ session('succes') }}</p>
        @endif

        @yield('contenu')
    </main>
</body>
</html>
