<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ isset($title) ? $title : "Page en cours" }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,100..900;1,100..900&family=Commissioner:wght@100..900&family=Funnel+Sans:ital,wght@0,300..800;1,300..800&family=Happy+Monkey&family=M+PLUS+Rounded+1c&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Outfit:wght@100..900&family=Radio+Canada:ital,wght@0,300..700;1,300..700&family=Story+Script&display=swap" rel="stylesheet">
    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js', 'resources/css/laly.css', 'resources/css/matheo.css'])
</head>
<body>
<header>
    <div class="header-container">
        <div class="logo-container">
            <a href="{{ route('accueil') }}">
                <img src="{{ Vite::asset('resources/images/logo.png') }}" alt="Logo Music Orientale" class="logo">
            </a>
        </div>
        <nav class="container">
            <a href="{{ route('accueil') }}">Accueil</a>
            <a href="{{ route('articles.index') }}">Articles</a>

            @auth
                    
        @can('create', Article::class)
            <p>
                <a href="{{ route('articles.create') }}">Créer un nouvel article</a>
            </p>
        @endcan
    

                <a href="{{ route('home') }}">
                    {{ Auth::user()->name }}
                </a>
                <a href="{{route('articles.create')}}">Céer un article</a>
                <a href="{{ route('logout') }}"
                   onclick="document.getElementById('logout').submit(); return false;">
                    Logout
                </a>
                <form id="logout" action="{{ route('logout') }}" method="post">
                    @csrf
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </div>
</header>

<main>
    @yield("contenu")
</main>

<footer>
<div class="logo-container">
        <a href="{{ route('accueil') }}"><img src="{{ Vite::asset('resources/images/logo.png') }}" alt="Logo Music Orientale" class="logo"></a>
</div>
<div id="infos">
<a href="">Mention Légale</a>
<a href="">Rédacteurs</a>
<a href="{{route('contact')}}">Contact</a>
</div>
</footer>

</body>
</html>
