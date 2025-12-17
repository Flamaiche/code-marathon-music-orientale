<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Avis #{{ $avis->id }}</title>
</head>
<body>
<h1>Avis sur l’article : {{ $avis->article->titre }}</h1>

<p><strong>Auteur :</strong> {{ $avis->user->name }}</p>

<p><strong>Publié le :</strong> {{ $avis->created_at->format('d/m/Y H:i') }}</p>

<p><strong>Contenu :</strong></p>
<p>{{ $avis->contenu }}</p>

@auth
    @if(auth()->id() === $avis->user_id)
        <p>
            <a href="{{ route('avis.edit', $avis) }}">Modifier</a>
        </p>
    @endif
@endauth

</body>
</html>
