@use(\App\Models\Article)
@extends("layout.app")

@section('contenu')

    @auth
        @can('create', Article::class)
            <p>
                <a href="{{ route('articles.create') }}">Créer un nouvel article</a>
            </p>
        @endcan
    @endauth

    <div class="articles">
        @foreach($articles as $a)
            <div>
                <h2>{{ $a->titre }}</h2>
                <img src="{{ $a->image }}" alt="">
                <p>{{ $a->resume }}</p>
                <span>{{ $a->editeur->name }}</span>
                <a href="{{ route('articles.show', ['article' => $a->id]) }}">Lire la suite</a>
            </div>
            @can('update', $a)
                {{-- Bouton modifier --}}
                <a href="{{ route('articles.edit', $a) }}">Modifier</a>

                @can('publish', $a)
                    {{-- Bouton activer (si pas encore en ligne) --}}
                    @if(!$a->en_ligne)
                        <form action="{{ route('articles.activate', $a) }}" method="POST" style="display:inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Activer</button>
                        </form>
                    @endif
                @endcan
            @endcan
        @endforeach
    </div>
@endsection
