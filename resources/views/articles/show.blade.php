@extends("layout.app")

@section('contenu')

    <img src="{{ $article->image }}" alt="">
    <h1>{{ $article->titre }}</h1>
    <h3>{{ $article->editeur->name }}</h3>

    {{-- Audio lié à l’article (optionnel) --}}
    @if($article->media)
        <p>
            <audio controls>
                <source src="{{ asset('storage/' . $article->media) }}" type="audio/mpeg">
                Votre navigateur ne supporte pas la balise audio.
            </audio>
        </p>
    @endif

    <p>
        {{ $article->texte }}
    </p>

    <span>{{ $article->updated_at }}</span>

    <p>lu {{ $article->nb_vues }}</p>

    @can('update', $article)
        {{-- Bouton modifier --}}
        <a href="{{ route('articles.edit', $article) }}">Modifier</a>

        @can('publish', $article)
            {{-- Bouton activer (si pas encore en ligne) --}}
            @if(! $article->en_ligne)
                <form action="{{ route('articles.activate', $article) }}" method="POST" style="display:inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Activer</button>
                </form>
            @endif
        @endcan
    @endcan
@endsection
