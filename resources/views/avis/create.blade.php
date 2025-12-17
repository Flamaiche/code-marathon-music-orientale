<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un avis</title>
</head>
<body>
<h1>Ajouter un avis pour l’article : {{ $article->titre }}</h1>

@if ($errors->any())
    <div>
        <h2>Erreurs :</h2>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('articles.avis.store', $article) }}">
    @csrf

    <p>
        <label for="contenu">Contenu de l’avis</label><br>
        <textarea id="contenu" name="contenu" rows="4">{{ old('contenu') }}</textarea>
    </p>

    <button type="submit">Envoyer l’avis</button>
</form>

</body>
</html>
