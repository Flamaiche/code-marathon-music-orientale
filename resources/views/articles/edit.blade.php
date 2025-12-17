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
            <label for="rythme_id">Rythme</label><br>
            <select id="rythme_id" name="rythme_id">
                <option value="">-- Choisir un rythme --</option>
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}"
                            {{ (string) old('rythme_id') === (string) $rythme->id ? 'selected' : '' }}>
                        {{ $rythme->texte }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="accessibilite_id">Accessibilité</label><br>
            <select id="accessibilite_id" name="accessibilite_id">
                <option value="">-- Choisir une accessibilité --</option>
                @foreach($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}"
                            {{ (string) old('accessibilite_id') === (string) $accessibilite->id ? 'selected' : '' }}>
                        {{ $accessibilite->texte }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="conclusion_id">Conclusion</label><br>
            <select id="conclusion_id" name="conclusion_id">
                <option value="">-- Choisir une conclusion --</option>
                @foreach($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}"
                            {{ (string) old('conclusion_id') === (string) $conclusion->id ? 'selected' : '' }}>
                        {{ $conclusion->texte }}
                    </option>
                @endforeach
            </select>
        </p>

        <button type="submit">Enregistrer les modifications</button>
    </form>
@endsection
