@extends('layout.app')

@section('contenu')
    <h1>Modifier l’article : {{ $article->titre }}</h1>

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

    <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <p>
            <label for="titre">Titre</label><br>
            <input type="text" id="titre" name="titre" value="{{ old('titre', $article->titre) }}">
        </p>

        <p>
            <label for="resume">Résumé</label><br>
            <textarea id="resume" name="resume" rows="3">{{ old('resume', $article->resume) }}</textarea>
        </p>

        <p>
            <label for="texte">Texte</label><br>
            <textarea id="texte" name="texte" rows="6">{{ old('texte', $article->texte) }}</textarea>
        </p>

        <p>
            <strong>Image actuelle :</strong> {{ $article->image }}</p>
        <p>
            <label for="image">Image (chemin ou URL)</label><br>
            <input type="text" id="image" name="image" value="{{ old('image', $article->image) }}">
        </p>

        <p>
            <strong>Media actuel :</strong>
            @if($article->media)
                {{ $article->media }}
                <br>
                <audio controls>
                    <source src="{{ asset('storage/' . $article->media) }}" type="audio/mpeg">
                    Votre navigateur ne supporte pas la balise audio.
                </audio>
            @else
                aucun
            @endif
        </p>

        <p>
            <label for="media">Nouveau média audio (optionnel)</label><br>
            <input type="file" id="media" name="media" accept="audio/*">
            {{-- Pas de old() pour un file input, normal. [web:51] --}}
        </p>

        <p>
            <label for="en_ligne">
                <input type="checkbox" id="en_ligne" name="en_ligne" value="1"
                        {{ old('en_ligne', $article->en_ligne) ? 'checked' : '' }}>
                Article en ligne
            </label>
        </p>

        <p>
            <label for="rythme_id">Rythme (id)</label><br>
            <input type="number" id="rythme_id" name="rythme_id" value="{{ old('rythme_id', $article->rythme_id) }}">
        </p>

        <p>
            <label for="accessibilite_id">Accessibilité (id)</label><br>
            <input type="number" id="accessibilite_id" name="accessibilite_id"
                   value="{{ old('accessibilite_id', $article->accessibilite_id) }}">
        </p>

        <p>
            <label for="conclusion_id">Conclusion (id)</label><br>
            <input type="number" id="conclusion_id" name="conclusion_id"
                   value="{{ old('conclusion_id', $article->conclusion_id) }}">
        </p>

        <button type="submit">Enregistrer les modifications</button>
    </form>
@endsection
