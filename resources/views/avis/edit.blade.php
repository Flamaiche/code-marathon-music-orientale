@extends('layout.app')

@section('contenu')
    <h1>Modifier votre avis sur : {{ $article->titre }}</h1>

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

    <form action="{{ route('articles.avis.update', [$article, $avis]) }}" method="POST">
        @csrf
        @method('PATCH')

        <p>
            <label for="contenu">Votre avis</label><br>
            <textarea id="contenu" name="contenu" rows="4">{{ old('contenu', $avis->contenu) }}</textarea>
        </p>

        <button type="submit">Mettre à jour</button>
    </form>

    <form action="{{ route('articles.avis.destroy', [$article, $avis]) }}" method="POST" style="margin-top: 1rem;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Supprimer cet avis ?')">
            Supprimer cet avis
        </button>
    </form>

    <p>
        <a href="{{ route('articles.show', $article) }}">← Retour à l’article</a>
    </p>
@endsection
