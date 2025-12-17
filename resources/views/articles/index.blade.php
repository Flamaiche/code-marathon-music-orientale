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
        @endforeach
    </div>
@endsection
