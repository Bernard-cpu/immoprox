<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'ImmoProximité')</title>
</head>
<body>
    <nav>
        <a href="{{ route('home') }}">ImmoProximité</a>

        @auth
            @if(auth()->user()->role === 'bailleur')
                {{-- à toi : lien vers "Mes annonces" (route à créer plus tard) --}}
            @endif

            @if(auth()->user()->role === 'admin')
                {{-- à toi : lien vers "Annonces à valider" (plus tard) --}}
            @endif

            <span>{{ auth()->user()->prenom }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Se déconnecter</button>
            </form>
        @else
            <a href="{{ route('login') }}">Connexion</a>
            <a href="{{ route('register') }}">Inscription</a>
        @endauth
    </nav>

    <main>
        @yield('contenu')
    </main>
</body>
</html>