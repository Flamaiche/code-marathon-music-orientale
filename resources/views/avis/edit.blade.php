<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un avis</title>
</head>
<body>
<h1>Modifier votre avis</h1>

<p>Article : {{ $avis->article->titre }}</p>
<p>Auteur : {{ $avis->user->name }}</p>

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

<form method="POST" action="{{ route('avis.update', $avis) }}">
    @csrf
    @method('PUT')

    <p>
        <label for="contenu">Contenu de l’avis</label><br>
        <textarea id="contenu" name="contenu" rows="4">{{ old('contenu', $avis->contenu) }}</textarea>
    </p>

    <button type="submit">Enregistrer les modifications</button>
</form>

<form method="POST" action="{{ route('avis.destroy', $avis) }}" style="margin-top:1rem;">
    @csrf
    @method('DELETE')
    <button type="submit">Supprimer cet avis</button>
</form>

</body>
</html>
