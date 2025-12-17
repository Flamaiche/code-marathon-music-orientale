@extends("layout.app")

@section('contenu')
    <h1>Créer un article</h1>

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

    {{-- Important : enctype pour l'upload de fichiers --}} {{-- [web:39][web:45] --}}
    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <p>
            <label for="titre">Titre</label><br>
            <input type="text" id="titre" name="titre" value="{{ old('titre') }}">
        </p>

        <p>
            <label for="resume">Résumé</label><br>
            <textarea id="resume" name="resume" rows="3">{{ old('resume') }}</textarea>
        </p>

        <p>
            <label for="texte">Texte</label><br>
            <textarea id="texte" name="texte" rows="6">{{ old('texte') }}</textarea>
        </p>

        <p>
            <label for="image">Image (chemin ou URL)</label><br>
            <input type="text" id="image" name="image" value="{{ old('image') }}">
        </p>

        {{-- Champ fichier audio pour "media" --}}
        <p>
            <label for="media">Audio (optionnel, mp3 / wav / ogg)</label><br>
            <input type="file" id="media" name="media" accept="audio/*">
            {{-- Pas de old() possible sur un input type="file", comportement normal des navigateurs. [web:51] --}}
        </p>

        <p>
            <label for="en_ligne">
                <input type="checkbox" id="en_ligne" name="en_ligne" value="1"
                        {{ old('en_ligne') ? 'checked' : '' }}>
                Mettre en ligne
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


        <button type="submit">Créer l’article</button>
    </form>
@endsection
